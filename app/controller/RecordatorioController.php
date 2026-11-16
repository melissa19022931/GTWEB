<?php
/**
 * Archivo:     app/controller/RecordatorioController.php
 * Descripción: Recordatorios con fecha/hora (RF-06) y la campana del navbar (RF-13).
 *              Todas las acciones responden JSON. Los recordatorios son personales.
 */
require_once APP_PATH . '/controller/ControllerPrivado.php';
require_once APP_PATH . '/model/Recordatorio.php';

class RecordatorioController extends ControllerPrivado
{
    private Recordatorio $modelo;

    public function __construct()
    {
        parent::__construct();
        $this->modelo = new Recordatorio();
    }

    /** JSON: recordatorios propios de una tarea (?id=). */
    public function listar(): void
    {
        $idTarea = (int)($_GET['id'] ?? 0);
        $this->json(['ok' => true, 'recordatorios' => $this->modelo->listarDeTarea($idTarea, Sesion::id())]);
    }

    /** JSON: crea un recordatorio para una tarea. */
    public function crear(): void
    {
        $this->exigirPostConToken();

        $idTarea = (int)($_POST['id'] ?? 0);
        $mensaje = $this->postTexto('mensaje');
        $fecha   = $this->parseFecha($this->postTexto('fecha_hora'));

        if ($fecha === null) {
            $this->fallo('Indica una fecha y hora válidas');
        }
        if (strtotime($fecha) < time() - 300) {
            $this->fallo('La fecha del recordatorio ya pasó');
        }
        if (mb_strlen($mensaje) > 255) {
            $this->fallo('El mensaje no puede superar 255 caracteres');
        }

        $r = $this->modelo->crear($idTarea, Sesion::id(), Sesion::esAdmin(), $fecha, $mensaje);
        if (($r['resultado'] ?? '') !== 'OK') {
            $this->fallo('La tarea no existe o no tienes acceso a ella', 404);
        }

        $this->auditar('CREAR_RECORDATORIO', "Creó un recordatorio para '{$r['titulo']}' ($fecha)", $idTarea);
        $this->ok('Recordatorio creado', ['recordatorios' => $this->modelo->listarDeTarea($idTarea, Sesion::id())]);
    }

    /** JSON: elimina un recordatorio propio. */
    public function eliminar(): void
    {
        $this->exigirPostConToken();

        $id = (int)($_POST['id'] ?? 0);
        $r  = $this->modelo->eliminar($id, Sesion::id());
        if (($r['resultado'] ?? '') !== 'OK') {
            $this->fallo('El recordatorio no existe', 404);
        }

        $idTarea = (int)$r['id_tarea'];
        $this->auditar('ELIMINAR_RECORDATORIO', "Eliminó un recordatorio (id $id)", $idTarea);
        $this->ok('Recordatorio eliminado', ['recordatorios' => $this->modelo->listarDeTarea($idTarea, Sesion::id())]);
    }

    /** JSON: recordatorios no leídos vencidos o por vencer en 24 h (campana). */
    public function pendientes(): void
    {
        $this->json(['ok' => true, 'recordatorios' => $this->modelo->pendientes(Sesion::id())]);
    }

    /** JSON: marca un recordatorio como leído. */
    public function leer(): void
    {
        $this->exigirPostConToken();
        $this->modelo->marcarLeido((int)($_POST['id'] ?? 0), Sesion::id());
        $this->ok('Recordatorio marcado como leído');
    }

    /** JSON: marca todos los recordatorios pendientes como leídos. */
    public function leerTodos(): void
    {
        $this->exigirPostConToken();
        $this->modelo->marcarTodosLeidos(Sesion::id());
        $this->ok('Recordatorios marcados como leídos');
    }
}
