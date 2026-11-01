<?php
/**
 * Archivo:     app/config/config.php
 * Descripción: Constantes generales del sistema.
 */
define('APP_NAME', 'Gestor de Tareas WEB');
define('APP_PATH', dirname(__DIR__));          // .../GTWEB/app
define('ROOT_PATH', dirname(APP_PATH));        // .../GTWEB

// URL base del proyecto. Ajustar si la carpeta en htdocs se llama distinto.
define('BASE_URL', '/GTWEB/');
define('ASSETS_URL', BASE_URL . 'assets/');

// Tiempo máximo de inactividad de la sesión (segundos): 30 minutos
define('SESSION_TIMEOUT', 1800);
