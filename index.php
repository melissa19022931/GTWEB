<?php
session_start();

require_once __DIR__ . '/app/config/config.php';
require_once APP_PATH . '/config/database.php';
require_once APP_PATH . '/helper/Sesion.php';
require_once APP_PATH . '/controller/AuthController.php';
require_once APP_PATH . '/controller/HomeController.php';
require_once APP_PATH . '/controller/CategoriaController.php';
require_once APP_PATH . '/controller/TareaController.php';
require_once APP_PATH . '/controller/CalendarioController.php';
require_once APP_PATH . '/controller/ReporteController.php';
require_once APP_PATH . '/controller/HistorialController.php';
require_once APP_PATH . '/controller/RecordatorioController.php';

$c = $_GET['c'] ?? 'home';
$a = $_GET['a'] ?? 'index';

// Solo texto: evita errores si alguien envía c[]=... o a[]=...
$c = is_string($c) ? $c : '';
$a = is_string($a) ? $a : '';

$mapa = [
    'home'        => 'HomeController',
    'auth'        => 'AuthController',
    'categoria'   => 'CategoriaController',
    'tarea'       => 'TareaController',
    'calendario'  => 'CalendarioController',
    'reporte'     => 'ReporteController',
    'historial'   => 'HistorialController',
    'recordatorio'=> 'RecordatorioController',
];

$clase = $mapa[$c] ?? null;

if (!$clase || !class_exists($clase)) {
    http_response_code(404);
    die("No existe el controlador: " . htmlspecialchars($c));
}

// No se permite invocar métodos "mágicos" (__construct, etc.)
if ($a === '' || $a[0] === '_') {
    http_response_code(404);
    die("No existe la acción '" . htmlspecialchars($a) . "' en " . $clase);
}

$ctrl = new $clase();

// is_callable descarta los métodos protected/private (json, vista, redirigir...)
if (!is_callable([$ctrl, $a])) {
    http_response_code(404);
    die("No existe la acción '" . htmlspecialchars($a) . "' en " . $clase);
}

$ctrl->$a();
