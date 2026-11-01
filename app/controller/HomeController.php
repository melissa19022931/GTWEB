<?php
/**
 * Archivo:     app/controller/HomeController.php
 * Descripción: Panel principal y página de error 404.
 */
require_once APP_PATH . '/controller/Controller.php';

class HomeController extends Controller
{
    /** Panel principal. */
    public function index(): void
    {
        // TODO: activar cuando el login esté integrado: Sesion::requerirLogin();
        $this->vista('home/index', ['titulo' => 'Inicio']);
    }

    /** Página no encontrada. */
    public function noEncontrado(): void
    {
        http_response_code(404);
        $this->vista('error/404', ['titulo' => 'Página no encontrada']);
    }
}
