<?php
/**
 * Archivo:     app/views/auth/login.php
 * Descripción: Formulario de inicio de sesión, integrado con AuthController::login().
 * Variables:   $error (opcional), $correo (opcional, se reusa si el login falla)
 */
$url = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
$h   = fn($s) => htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
?>
  <main class="auth-page">
    <section class="auth-card">
      <a class="auth-brand" href="<?= $url('home') ?>"><span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span><span><strong>Gestor de Tareas</strong><small>Inicia sesión en tu espacio de administración.</small></span></a>
      <div class="auth-visual"><img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80" alt="Equipo trabajando en un gestor de tareas"></div>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= $h($error) ?></div>
      <?php endif; ?>

      <form class="needs-validation" action="<?= $url('auth', 'login') ?>" method="post" novalidate>
        <div class="mb-4">
          <p class="eyebrow mb-1">Acceso seguro</p>
          <h1 class="h3 mb-1">Iniciar sesión</h1>
          <p class="text-muted mb-0">Inicia sesión en tu espacio en el gestor de tareas.</p>
        </div>

        <div class="mb-3">
          <label class="form-label" for="loginEmail">Dirección de email</label>
          <input class="form-control" id="loginEmail" name="correo" type="email" value="<?= $h($correo ?? '') ?>" required>
          <div class="invalid-feedback">Ingresa un email válido.</div>
        </div>
        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <label class="form-label" for="loginPassword">Contraseña</label>
            <a class="small fw-semibold" href="<?= $url('auth', 'recuperar') ?>">¿Olvidaste tu contraseña?</a>
          </div>
          <input class="form-control" id="loginPassword" name="contrasena" type="password" minlength="6" required>
          <div class="invalid-feedback">La contraseña debe tener al menos 6 caracteres.</div>
        </div>
        <div class="form-check mb-4">
          <input class="form-check-input" type="checkbox" id="rememberMe">
          <label class="form-check-label" for="rememberMe">Recordarme</label>
        </div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Iniciar sesión</button>
      </form>

      <div class="auth-footer">¿Nuevo aquí? <a href="<?= $url('auth', 'registrar') ?>">Crea una cuenta</a></div>
    </section>
  </main>