<?php
/**
 * Archivo:     app/controller/HistorialController.php
 * Descripción: Historial de tareas (RF-10), leído de la tabla AUDITORIA.
 *              Filtros por GET: q (texto), accion, ambito (tareas|todo), pagina.
 * Acciones:    index
 */
require_once APP_PATH . '/controller/ControllerPrivado.php';
require_once APP_PATH . '/model/Historial.php';

class HistorialController extends ControllerPrivado
{
    /** Acciones conocidas y su etiqueta para mostrar. */
    private const ACCIONES = [
        'CREAR_TAREA'           => 'Tarea creada',
        'EDITAR_TAREA'          => 'Tarea editada',
        'ESTADO_TAREA'          => 'Cambio de estado',
        'ELIMINAR_TAREA'        => 'Tarea eliminada',
        'ASIGNAR_TAREA'         => 'Colaborador agregado',
        'QUITAR_ASIGNACION'     => 'Colaborador quitado',
        'CREAR_RECORDATORIO'    => 'Recordatorio creado',
        'ELIMINAR_RECORDATORIO' => 'Recordatorio eliminado',
        'LOGIN'                 => 'Inicio de sesión',
        'LOGOUT'                => 'Cierre de sesión',
        'CAMBIAR_CLAVE'         => 'Cambio de contraseña',
        'CREAR_CATEGORIA'       => 'Categoría creada',
        'EDITAR_CATEGORIA'      => 'Categoría editada',
        'ELIMINAR_CATEGORIA'    => 'Categoría eliminada',
    ];

    private const POR_PAGINA = 20;

    public function index(): void
    {
        $modelo = new Historial();

        $buscar = mb_substr($this->getTexto('q'), 0, 100);
        $accion = $this->getTexto('accion');
        if (!isset(self::ACCIONES[$accion])) {
            $accion = '';
        }
        $ambito      = $this->getTexto('ambito') === 'todo' ? 'todo' : 'tareas';
        $soloTareas  = $ambito === 'tareas';
        $id          = Sesion::id();
        $esAdmin     = Sesion::esAdmin();

        $total   = $modelo->contar($id, $esAdmin, $buscar, $accion, $soloTareas);
        $paginas = max(1, (int)ceil($total / self::POR_PAGINA));
        $pagina  = min($paginas, max(1, (int)($_GET['pagina'] ?? 1)));
        $filas   = $modelo->listar($id, $esAdmin, $buscar, $accion, $soloTareas, self::POR_PAGINA, ($pagina - 1) * self::POR_PAGINA);

        $this->vistaInterna('historial/index', [
            'titulo'   => 'Historial',
            'filas'    => $filas,
            'acciones' => self::ACCIONES,
            'filtros'  => ['q' => $buscar, 'accion' => $accion, 'ambito' => $ambito],
            'total'    => $total,
            'pagina'   => $pagina,
            'paginas'  => $paginas,
        ]);
    }
}
