<?php
/**
 * Archivo:     app/views/auth/register.php
 * Descripción: Formulario de registro, integrado con AuthController::registrar().
 * Variables:   $errores (opcional, array), $datos (opcional: nombre, correo)
 */
$url = fn(string $c, string $a = 'index') => BASE_URL . "index.php?c=$c&a=$a";
$h   = fn($s) => htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
?>
  <main class="auth-page">
    <section class="auth-card">
      <a class="auth-brand" href="<?= $url('home') ?>"><span class="brand-icon"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i></span><span><strong>Gestor de Tareas</strong><small>Crea tu cuenta para empezar.</small></span></a>

      <?php if (!empty($errores)): ?>
        <div class="alert alert-danger" role="alert">
          <ul class="mb-0">
            <?php foreach ($errores as $e): ?>
              <li><?= $h($e) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form class="needs-validation" action="<?= $url('auth', 'registrar') ?>" method="post" novalidate>
        <div class="mb-4">
          <p class="eyebrow mb-1">Nuevo usuario</p>
          <h1 class="h3 mb-1">Registrarse</h1>
          <p class="text-muted mb-0">Crea tu cuenta en el gestor de tareas.</p>
        </div>

        <div class="mb-3">
          <label class="form-label" for="regNombre">Nombre</label>
          <input class="form-control" id="regNombre" name="nombre" type="text" maxlength="100" value="<?= $h($datos['nombre'] ?? '') ?>" required>
          <div class="invalid-feedback">El nombre es obligatorio.</div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="regEmail">Dirección de email</label>
          <input class="form-control" id="regEmail" name="correo" type="email" value="<?= $h($datos['correo'] ?? '') ?>" required>
          <div class="invalid-feedback">Ingresa un email válido.</div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="regPassword">Contraseña</label>
          <input class="form-control" id="regPassword" name="contrasena" type="password" minlength="6" required>
          <div class="invalid-feedback">Mínimo 6 caracteres.</div>
        </div>
        <div class="mb-4">
          <label class="form-label" for="regPassword2">Confirmar contraseña</label>
          <input class="form-control" id="regPassword2" name="contrasena2" type="password" minlength="6" required>
          <div class="invalid-feedback">Repite la contraseña.</div>
        </div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-person-plus" aria-hidden="true"></i> Crear cuenta</button>
      </form>

      <div class="auth-footer">¿Ya tienes cuenta? <a href="<?= $url('auth', 'login') ?>">Inicia sesión</a></div>
    </section>
  </main>