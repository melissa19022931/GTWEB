<?php

$url = function($controlador, $accion) {
    return BASE_URL . "index.php?c=$controlador&a=$accion";
};

$flash = Sesion::obtenerFlash();
?>

<main class="auth-page">
    <section class="auth-card">

        <a class="auth-brand" href="<?= $url('home', 'index') ?>">
            <span class="brand-icon">
                <i class="bi bi-check2-square"></i>
            </span>

            <span>
                <strong>Gestor de Tareas</strong>
                <small>Inicia sesión para continuar.</small>
            </span>
        </a>

        <?php if (!empty($flash)): ?>
            <div class="alert alert-<?= $flash['tipo'] ?>">
                <?= htmlspecialchars($flash['mensaje']) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="<?= $url('auth', 'login') ?>" method="post">

            <div class="mb-4">
                <h1 class="h3 mb-1">Iniciar sesión</h1>
                <p class="text-muted">
                    Ingresa los datos de tu cuenta.
                </p>
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>

                <input
                    class="form-control"
                    type="email"
                    name="correo"
                    value="<?= htmlspecialchars($correo ?? '') ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>

                <input
                    class="form-control"
                    type="password"
                    name="contrasena"
                    required>
            </div>

            <div class="mb-3">
                <a href="<?= $url('auth', 'recuperar') ?>">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>

            <button class="btn btn-primary w-100" type="submit">
                Iniciar sesión
            </button>

        </form>

        <div class="auth-footer">
            ¿No tienes una cuenta?
            <a href="<?= $url('auth', 'registrar') ?>">
                Registrarse
            </a>
        </div>

    </section>
</main>