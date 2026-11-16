<?php
/**
 * Archivo:     app/controller/HomeController.php
 * Descripción: Panel principal (resumen de tareas) y página de error 404.
 */
require_once APP_PATH . '/controller/Controller.php';
require_once APP_PATH . '/model/Reporte.php';

class HomeController extends Controller
{
    /** Panel principal: totales por estado y próximas fechas límite. */
    public function index(): void
    {
        Sesion::requerirLogin();

        $modelo  = new Reporte();
        $id      = Sesion::id();
        $esAdmin = Sesion::esAdmin();

        $this->vista('home/index', [
            'titulo'   => 'Panel',
            'resumen'  => $modelo->resumen($id, $esAdmin),
            'proximas' => $modelo->proximas($id, $esAdmin),
        ]);
    }

    /** Página no encontrada. */
    public function noEncontrado(): void
    {
        http_response_code(404);
        $this->vista('error/404', ['titulo' => 'Página no encontrada']);
    }
}