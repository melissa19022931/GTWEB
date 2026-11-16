<?php

require_once APP_PATH . '/controller/Controller.php';
require_once APP_PATH . '/helper/Sesion.php';

class HomeController extends Controller
{
    public function index(): void
    {
        Sesion::requerirLogin();

        $this->vistaInterna('home/index', [
            'titulo' => 'Inicio'
        ]);
    }
}