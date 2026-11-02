<?php echo "HEADER NUEVO"; ?>
<?php
/**
 * Archivo:     app/view/layout/header.php
 * Descripción: Encabezado común (plantilla adminHMD): <head>, estilos y apertura del <body>.
 * Variable:    $titulo (opcional) título de la página
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gestor de Tareas WEB">
  <title><?= htmlspecialchars(($titulo ?? 'Inicio') . ' | Gestor de Tareas') ?></title>

  <link rel="stylesheet" href="/GTWEB/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/GTWEB/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="/GTWEB/assets/css/style.css">
</head>

<body<?= !empty($bodyClass) ? ' class="' . htmlspecialchars($bodyClass) . '"' : '' ?>>
