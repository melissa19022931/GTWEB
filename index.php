<?php

session_start();

require_once __DIR__ . '/app/config/config.php';
require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helper/Sesion.php';

$controlador = $_GET['c'] ?? 'home';
$accion = $_GET['a'] ?? 'index';

$mapa = [
    'auth' => 'AuthController',
    'home' => 'HomeController',
    'categoria' => 'CategoriaController',
    'tarea' => 'TareaController'
];

$clase = $mapa[$controlador] ?? null;

if (!$clase) {
    die('Controlador no encontrado');
}

$archivo = APP_PATH . '/controller/' . $clase . '.php';

if (!file_exists($archivo)) {
    die('Archivo del controlador no encontrado');
}

require_once $archivo;

if (!class_exists($clase)) {
    die('Controlador no encontrado');
}

$objeto = new $clase();

if (!method_exists($objeto, $accion)) {
    die('Acción no encontrada');
}

$objeto->$accion();