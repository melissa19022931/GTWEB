<?php
/**
 * Archivo:     app/controller/TareaController.php
 * Descripción: CRUD de tareas (RF-12), búsqueda y filtros AJAX (RF-08, RF-15)
 *              y colaboración/asignación (RF-09, RF-16).
 */
require_once APP_PATH . '/controller/ControllerPrivado.php';
require_once APP_PATH . '/model/Tarea.php';
require_once APP_PATH . '/model/Categoria.php';

class TareaController extends ControllerPrivado
{
    private const PRIORIDADES = ['Baja', 'Media', 'Alta'];
    private const ESTADOS     = ['Pendiente', 'En progreso', 'Completada'];

    private Tarea $modelo;

    public function __construct()
    {
        parent::__construct();
        $this->modelo = new Tarea();
    }

    /** Muestra la página; la tabla se llena por AJAX con listar(). */
    public function index(): void
    {
        $this->vistaInterna('tareas/index', [
            'titulo'     => 'Mis tareas',
            'token'      => Sesion::token(),
            'categorias' => (new Categoria())->listar(),
            'idInicial'  => (int)($_GET['id'] ?? 0),
            'scripts'    => ['tareas.js'],
        ]);
    }

    /** JSON: tareas visibles para el usuario, con filtros opcionales por GET. */
    public function listar(): void
    {
        $estado    = $this->getTexto('estado');
        $prioridad = $this->getTexto('prioridad');
        $alcance   = $this->getTexto('alcance');

        $filtros = [
            'q'         => mb_substr($this->getTexto('q'), 0, 100),
            'categoria' => (int)($_GET['categoria'] ?? 0),
            'estado'    => in_array($estado, self::ESTADOS, true) ? $estado : '',
            'prioridad' => in_array($prioridad, self::PRIORIDADES, true) ? $prioridad : '',
            'desde'     => $this->parseFecha($this->getTexto('desde'), true),
            'hasta'     => $this->parseFecha($this->getTexto('hasta'), true),
            'alcance'   => in_array($alcance, ['propias', 'asignadas'], true) ? $alcance : 'todas',
        ];

        $this->json([
            'ok'     => true,
            'tareas' => $this->modelo->listar(Sesion::id(), Sesion::esAdmin(), $filtros),
        ]);
    }

    /** JSON: crea (id vacío) o edita (id > 0) una tarea. */
    public function guardar(): void
    {
        $this->exigirPostConToken();

        $id = (int)($_POST['id'] ?? 0);
        $d  = $this->leerDatos();

        if ($id > 0) {
            $r = $this->modelo->editar($id, Sesion::id(), Sesion::esAdmin(), $d['categoria'], $d['titulo'], $d['descripcion'], $d['prioridad'], $d['fecha']);
            $tipoAccion = 'EDITAR_TAREA';
            $detalle    = "Editó la tarea '{$d['titulo']}'";
            $idTarea    = $id;
        } else {
            $r = $this->modelo->crear(Sesion::id(), $d['categoria'], $d['titulo'], $d['descripcion'], $d['prioridad'], $d['fecha']);
            $tipoAccion = 'CREAR_TAREA';
            $detalle    = "Creó la tarea '{$d['titulo']}'";
            $idTarea    = (int)($r['id_tarea'] ?? 0);
        }

        $this->rechazarSiError($r['resultado'] ?? 'ERROR');

        $this->auditar($tipoAccion, $detalle, $idTarea);
        $this->ok('Tarea guardada con éxito');
    }

    /** JSON: cambia el estado de una tarea. */
    public function cambiarEstado(): void
    {
        $this->exigirPostConToken();

        $id     = (int)($_POST['id'] ?? 0);
        $estado = $this->postTexto('estado');
        if (!in_array($estado, self::ESTADOS, true)) {
            $this->fallo('El estado no es válido');
        }

        $r = $this->modelo->cambiarEstado($id, Sesion::id(), Sesion::esAdmin(), $estado);
        $this->rechazarSiError($r['resultado'] ?? 'ERROR');

        $this->auditar('ESTADO_TAREA', "Cambió la tarea '{$r['titulo']}' a $estado", $id);
        $this->ok('Estado actualizado');
    }

    /** JSON: elimina una tarea (con sus recordatorios y asignaciones). */
    public function eliminar(): void
    {
        $this->exigirPostConToken();

        $id = (int)($_POST['id'] ?? 0);
        $r  = $this->modelo->eliminar($id, Sesion::id(), Sesion::esAdmin());
        $this->rechazarSiError($r['resultado'] ?? 'ERROR');

        // La tarea ya no existe: el registro de auditoría queda sin id_tarea
        $this->auditar('ELIMINAR_TAREA', "Eliminó la tarea '{$r['titulo']}' (id $id)");
        $this->ok('Tarea eliminada');
    }

    

    /** JSON: colaboradores de una tarea y usuarios que se pueden asignar. */
    public function colaboradores(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $this->json([
            'ok'            => true,
            'colaboradores' => $this->modelo->asignados($id, Sesion::id(), Sesion::esAdmin()),
            'usuarios'      => $this->modelo->usuariosAsignables(),
        ]);
    }

    /** JSON: asigna una persona a la tarea. */
    public function asignar(): void
    {
        $this->exigirPostConToken();

        $id        = (int)($_POST['id'] ?? 0);
        $idUsuario = (int)($_POST['id_usuario'] ?? 0);

        $r = $this->modelo->asignar($id, Sesion::id(), Sesion::esAdmin(), $idUsuario);
        $this->rechazarSiError($r['resultado'] ?? 'ERROR');

        $this->auditar('ASIGNAR_TAREA', "Asignó la tarea '{$r['titulo']}' a {$r['usuario']}", $id);
        $this->ok('Colaborador agregado', [
            'colaboradores' => $this->modelo->asignados($id, Sesion::id(), Sesion::esAdmin()),
        ]);
    }

    /** JSON: quita una asignación (o la persona asignada sale de la tarea). */
    public function quitarAsignacion(): void
    {
        $this->exigirPostConToken();

        $id        = (int)($_POST['id'] ?? 0);
        $idUsuario = (int)($_POST['id_usuario'] ?? 0);

        $r = $this->modelo->quitarAsignacion($id, Sesion::id(), Sesion::esAdmin(), $idUsuario);
        $this->rechazarSiError($r['resultado'] ?? 'ERROR');

        $this->auditar('QUITAR_ASIGNACION', "Quitó a {$r['usuario']} de la tarea '{$r['titulo']}'", $id);
        $this->ok('Colaborador quitado', [
            'colaboradores' => $this->modelo->asignados($id, Sesion::id(), Sesion::esAdmin()),
        ]);
    }

    

    /** Valida y normaliza los datos del formulario de tarea. Responde error JSON si algo falla. */
    private function leerDatos(): array
    {
        $titulo      = $this->postTexto('titulo');
        $descripcion = $this->postTexto('descripcion');
        $prioridad   = $this->postTexto('prioridad') ?: 'Media';
        $categoria   = (int)($_POST['categoria'] ?? 0);
        $textoFecha  = $this->postTexto('fecha_limite');

        if ($titulo === '' || mb_strlen($titulo) > 150) {
            $this->fallo('El título es obligatorio (máximo 150 caracteres)');
        }
        if (mb_strlen($descripcion) > 1000) {
            $this->fallo('La descripción no puede superar 1000 caracteres');
        }
        if (!in_array($prioridad, self::PRIORIDADES, true)) {
            $this->fallo('La prioridad no es válida');
        }
        if ($categoria <= 0) {
            $this->fallo('Debes elegir una categoría');
        }

        $fecha = $this->parseFecha($textoFecha);
        if ($textoFecha !== '' && $fecha === null) {
            $this->fallo('La fecha límite no es válida');
        }

        return [
            'titulo'      => $titulo,
            'descripcion' => $descripcion,
            'prioridad'   => $prioridad,
            'categoria'   => $categoria,
            'fecha'       => $fecha,
        ];
    }

    /** Si el resultado del procedimiento no es OK, responde el error JSON correspondiente. */
    private function rechazarSiError(string $resultado): void
    {
        $errores = [
            'NO_EXISTE'          => ['danger',  'La tarea no existe', 404],
            'SIN_PERMISO'        => ['danger',  'No tienes permiso para esta acción sobre la tarea', 403],
            'CATEGORIA_INVALIDA' => ['danger',  'La categoría elegida no existe', 422],
            'USUARIO_INVALIDO'   => ['danger',  'La persona elegida no existe o está desactivada', 422],
            'ES_PROPIETARIO'     => ['warning', 'Esa persona ya es la propietaria de la tarea', 409],
            'DUPLICADO'          => ['warning', 'Esa persona ya está asignada a la tarea', 409],
            'NO_ASIGNADO'        => ['warning', 'Esa persona no está asignada a la tarea', 409],
        ];
        if ($resultado === 'OK') {
            return;
        }
        [$tipo, $texto, $codigo] = $errores[$resultado] ?? ['danger', 'No se pudo completar la operación', 500];
        $this->fallo($texto, $codigo, $tipo);
    }
}
