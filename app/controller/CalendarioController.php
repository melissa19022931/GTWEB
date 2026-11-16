<?php
/**
 * Archivo:     app/controller/CalendarioController.php
 * Descripción: Calendario mensual (RF-17): fechas límite de tareas y recordatorios propios.
 * Acciones:    index (vista), eventos (JSON)
 */
require_once APP_PATH . '/controller/ControllerPrivado.php';
require_once APP_PATH . '/model/Tarea.php';

class CalendarioController extends ControllerPrivado
{
    private Tarea $modelo;

    public function __construct()
    {
        parent::__construct();
        $this->modelo = new Tarea();
    }

    /** Muestra el calendario; los eventos se piden por AJAX para cada mes. */
    public function index(): void
    {
        $this->vistaInterna('calendario/index', [
            'titulo'  => 'Calendario',
            'scripts' => ['calendario.js'],
        ]);
    }

    /** JSON: eventos entre ?desde=YYYY-MM-DD y ?hasta=YYYY-MM-DD (máximo 62 días). */
    public function eventos(): void
    {
        $desde = $this->parseFecha($this->getTexto('desde'), true);
        $hasta = $this->parseFecha($this->getTexto('hasta'), true);

        if ($desde === null || $hasta === null || $hasta < $desde) {
            $this->fallo('El rango de fechas no es válido');
        }
        $dias = (strtotime($hasta) - strtotime($desde)) / 86400;
        if ($dias > 62) {
            $this->fallo('El rango de fechas es demasiado grande');
        }

        $this->json([
            'ok'      => true,
            'eventos' => $this->modelo->eventos(Sesion::id(), Sesion::esAdmin(), $desde, $hasta),
        ]);
    }
}
