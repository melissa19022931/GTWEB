<?php

$url = function($controlador, $accion) {
    return BASE_URL . "index.php?c=$controlador&a=$accion";
};
?>

<main class="auth-page">
    <section class="auth-card">

        <a class="auth-brand" href="<?= $url('auth', 'login') ?>">
            <span class="brand-icon">
                <i class="bi bi-check2-square"></i>
            </span>

            <span>
                <strong>Gestor de Tareas</strong>
                <small>Crea una nueva cuenta.</small>
            </span>
        </a>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="<?= $url('auth', 'registrar') ?>" method="post">

            <div class="mb-4">
                <h1 class="h3 mb-1">Registrarse</h1>
                <p class="text-muted">
                    Complete la información solicitada.
                </p>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre</label>

                <input
                    class="form-control"
                    type="text"
                    name="nombre"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>

                <input
                    class="form-control"
                    type="email"
                    name="correo"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>

                <input
                    class="form-control"
                    type="password"
                    name="contrasena"
                    minlength="6"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmar contraseña</label>

                <input
                    class="form-control"
                    type="password"
                    name="confirmar"
                    minlength="6"
                    required>
            </div>

            <button class="btn btn-primary w-100" type="submit">
                Crear cuenta
            </button>

        </form>

        <div class="auth-footer">
            ¿Ya tienes una cuenta?
            <a href="<?= $url('auth', 'login') ?>">
                Iniciar sesión
            </a>
        </div>

    </section>
</main>