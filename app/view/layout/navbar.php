<?php
/**
 * Archivo:     app/view/layout/navbar.php
 * Descripción: Menú lateral (sidebar) y barra superior. El menú cambia según el rol.
 *              Abre <div class="admin-shell"> y <div class="admin-main">; los cierra footer.php.
 */
$actual = strtolower($_GET['c'] ?? 'home');
$url    = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
$activo = fn(string $c) => $actual === $c ? ' active' : '';
$nombre = Sesion::activa() ? Sesion::nombre() : 'Invitado';
$rol    = Sesion::activa() ? Sesion::rol() : 'Sin sesión';
?>
<div class="admin-shell">
  <div class="sidebar-backdrop" data-sidebar-close></div>

  <aside class="admin-sidebar" id="adminSidebar" aria-label="Navegación principal">
    <div class="sidebar-header">
      <a class="brand-mark" href="<?= $url('home') ?>" aria-label="Gestor de Tareas">
        <span class="brand-icon"><i class="bi bi-check2-square" aria-hidden="true"></i></span>
        <span class="brand-copy">
          <span class="brand-title">Gestor de Tareas</span>
          <span class="brand-subtitle">Organiza tu trabajo</span>
        </span>
      </a>
    </div>

    <nav class="sidebar-nav">
      <a class="nav-link<?= $activo('home') ?>" href="<?= $url('home') ?>">
        <span class="nav-icon"><i class="bi bi-speedometer2" aria-hidden="true"></i></span>
        <span class="nav-text">Panel</span>
      </a>
      <a class="nav-link<?= $activo('tarea') ?>" href="<?= $url('tarea') ?>">
        <span class="nav-icon"><i class="bi bi-list-check" aria-hidden="true"></i></span>
        <span class="nav-text">Mis tareas</span>
      </a>
      <a class="nav-link<?= $activo('calendario') ?>" href="<?= $url('calendario') ?>">
        <span class="nav-icon"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
        <span class="nav-text">Calendario</span>
      </a>
      <a class="nav-link<?= $activo('reporte') ?>" href="<?= $url('reporte') ?>">
        <span class="nav-icon"><i class="bi bi-bar-chart-line" aria-hidden="true"></i></span>
        <span class="nav-text">Reportes</span>
      </a>
      <a class="nav-link<?= $activo('historial') ?>" href="<?= $url('historial') ?>">
        <span class="nav-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
        <span class="nav-text">Historial</span>
      </a>

      <?php if (Sesion::esAdmin()): ?>
      <a class="nav-link<?= $activo('categoria') ?>" href="<?= $url('categoria') ?>">
        <span class="nav-icon"><i class="bi bi-tags" aria-hidden="true"></i></span>
        <span class="nav-text">Categorías</span>
      </a>
      <a class="nav-link<?= $activo('usuario') ?>" href="<?= $url('usuario') ?>">
        <span class="nav-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
        <span class="nav-text">Usuarios</span>
      </a>
      <?php endif; ?>
    </nav>

    <div class="sidebar-user">
      <img class="avatar-img avatar-md sidebar-user-avatar" src="<?= ASSETS_URL ?>images/avatar/avatar.jpg" alt="<?= htmlspecialchars($nombre) ?>">
      <strong><?= htmlspecialchars($nombre) ?></strong>
      <small><?= htmlspecialchars($rol) ?></small>
    </div>

    <div class="sidebar-footer">
      <span class="status-dot"></span>
      <span class="sidebar-footer-text">Sistema funcionando correctamente</span>
    </div>
  </aside>

  <div class="admin-main">
    <nav class="navbar admin-navbar navbar-expand bg-white">
      <div class="container-fluid px-3 px-lg-4">
        <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true" aria-label="Mostrar u ocultar menú">
          <span></span><span></span><span></span>
        </button>

        <div class="navbar-actions ms-auto">
          <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Cambiar tema" title="Cambiar tema">
            <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
          </button>

          <div class="dropdown">
            <button class="icon-button" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Recordatorios">
              <i class="bi bi-bell" aria-hidden="true"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end notification-menu">
              <div class="dropdown-header fw-bold text-body">Recordatorios</div>
              <!-- TODO: cargar recordatorios reales (RF-13) -->
              <span class="dropdown-item-text text-muted small">No tienes recordatorios pendientes.</span>
            </div>
          </div>

          <div class="dropdown">
            <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img class="avatar-img avatar-sm" src="<?= ASSETS_URL ?>images/avatar/avatar.jpg" alt="<?= htmlspecialchars($nombre) ?>">
              <span class="profile-name d-none d-sm-inline"><?= htmlspecialchars($nombre) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= $url('auth', 'cambiarClave') ?>">Cambiar contraseña</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="<?= $url('auth', 'logout') ?>">Cerrar sesión</a></li>
            </ul>
          </div>
        </div>
      </div>
    </nav>
