<?php
/**
 * Archivo:     app/controller/CategoriaController.php
 * Descripción: CRUD de categorías (RF-11) con AJAX. Solo el Administrador.
 * Acciones:    index (vista), listar, guardar, eliminar (las tres últimas responden JSON)
 */
require_once APP_PATH . '/controller/Controller.php';
require_once APP_PATH . '/model/Categoria.php';
require_once APP_PATH . '/model/Auditoria.php';

class CategoriaController extends Controller
{
    private Categoria $modelo;

    public function __construct()
    {
        // En AJAX no se redirige: se responde JSON para que el JS decida qué hacer
        if ($this->esAjax()) {
            if (!Sesion::activa()) {
                $this->json(['ok' => false, 'tipo' => 'warning', 'mensaje' => 'Tu sesión expiró, inicia sesión de nuevo'], 401);
            }
            if (!Sesion::esAdmin()) {
                $this->json(['ok' => false, 'tipo' => 'danger', 'mensaje' => 'No tienes permiso para esta acción'], 403);
            }
        }
        Sesion::requerirAdmin();
        $this->modelo = new Categoria();
    }

    /** Muestra la página; la tabla se llena por AJAX con listar(). */
    public function index(): void
    {
        $this->vistaInterna('categoria/index', [
            'titulo'  => 'Categorías',
            'token'   => Sesion::token(),
            'scripts' => ['categorias.js'],
        ]);
    }

    /** JSON: lista de categorías. */
    public function listar(): void
    {
        $this->json(['ok' => true, 'categorias' => $this->modelo->listar()]);
    }

    /** JSON: crea (id vacío) o edita (id > 0) una categoría. */
    public function guardar(): void
    {
        $this->exigirPostConToken();

        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');

        if ($nombre === '' || mb_strlen($nombre) > 60) {
            $this->respuesta(false, 'danger', 'El nombre es obligatorio (máximo 60 caracteres)', 422);
        }
        if (mb_strlen($descripcion) > 255) {
            $this->respuesta(false, 'danger', 'La descripción no puede superar 255 caracteres', 422);
        }

        if ($id > 0) {
            $r = $this->modelo->editar($id, $nombre, $descripcion);
            $tipoAccion = 'EDITAR_CATEGORIA';
            $detalle = "Editó la categoría '$nombre' (id $id)";
        } else {
            $r = $this->modelo->crear($nombre, $descripcion);
            $tipoAccion = 'CREAR_CATEGORIA';
            $detalle = "Creó la categoría '$nombre'";
        }

        if ($r['resultado'] === 'DUPLICADO') {
            $this->respuesta(false, 'danger', 'Ya existe una categoría con ese nombre', 409);
        }
        if ($r['resultado'] !== 'OK') {
            $this->respuesta(false, 'danger', 'La categoría no existe', 404);
        }

        Auditoria::registrar(Sesion::id(), $tipoAccion, $detalle);
        $this->respuesta(true, 'success', 'Operación realizada con éxito');
    }

    /** JSON: elimina una categoría; si tiene tareas, las pasa a la categoría destino. */
    public function eliminar(): void
    {
        $this->exigirPostConToken();

        $id      = (int)($_POST['id'] ?? 0);
        $destino = (int)($_POST['destino'] ?? 0);

        $r = $destino > 0
            ? $this->modelo->reasignarYEliminar($id, $destino)
            : $this->modelo->eliminar($id);

        $errores = [
            'NO_EXISTE'        => ['danger',  'La categoría no existe', 404],
            'PROTEGIDA'        => ['warning', "La categoría 'General' no se puede eliminar", 409],
            'CON_TAREAS'       => ['warning', 'La categoría tiene tareas asociadas; elige otra para reasignarlas', 409],
            'DESTINO_INVALIDO' => ['danger',  'La categoría de destino no es válida', 422],
        ];
        if (isset($errores[$r['resultado']])) {
            [$tipo, $texto, $codigo] = $errores[$r['resultado']];
            $this->respuesta(false, $tipo, $texto, $codigo);
        }

        Auditoria::registrar(Sesion::id(), 'ELIMINAR_CATEGORIA', "Eliminó la categoría id $id");
        $this->respuesta(true, 'success', 'Operación realizada con éxito');
    }

    /** Solo POST y con token CSRF válido; si no, responde error JSON. */
    private function exigirPostConToken(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->respuesta(false, 'danger', 'Método no permitido', 405);
        }
        if (!Sesion::tokenValido($_POST['token'] ?? null)) {
            $this->respuesta(false, 'danger', 'La sesión del formulario expiró, recarga la página', 403);
        }
    }

    /** Respuesta JSON estándar; adjunta la lista actualizada para que la tabla se redibuje. */
    private function respuesta(bool $ok, string $tipo, string $mensaje, int $codigo = 200): void
    {
        $datos = ['ok' => $ok, 'tipo' => $tipo, 'mensaje' => $mensaje];
        if ($ok) {
            $datos['categorias'] = $this->modelo->listar();
        }
        $this->json($datos, $codigo);
    }
}
