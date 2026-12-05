<?php
/**
 * Archivo:     app/view/layout/header.php
 * Descripción: Encabezado común (plantilla adminHMD): <head>, estilos y apertura del <body>.
 * Variables:   $titulo (opcional), $bodyClass (opcional, ej: 'auth-body')
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Gestor de Tareas WEB">
  <title><?= htmlspecialchars(($titulo ?? 'Inicio') . ' | Gestor de Tareas') ?></title>

  <link rel="icon" href="<?= ASSETS_URL ?>images/brand/favicon.png">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/bootstrap.min.css">
  <link rel="icon" type="image/svg+xml" href="<?= ASSETS_URL ?>images/brand/logo/logo-icon.svg">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css">
</head>

<body data-assets="<?= ASSETS_URL ?>"<?= !empty($bodyClass) ? ' class="' . htmlspecialchars($bodyClass) . '"' : '' ?>>

