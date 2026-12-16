<main class="auth-page">
    <section class="auth-card">

        <a class="auth-brand" href="<?= BASE_URL ?>index.php?c=auth&a=login">
            <span class="brand-icon">
                <i class="bi bi-check2-square"></i>
            </span>

            <span>
                <strong>Gestor de Tareas</strong>
                <small>Recupera el acceso a tu cuenta.</small>
            </span>
        </a>

        <div class="auth-visual">
            <img
                src="<?= ASSETS_URL ?>images/png/dasher-ui-bootstrap-5.jpg"
                alt="Gestor de Tareas">
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form
            method="post"
            action="<?= BASE_URL ?>index.php?c=auth&a=recuperar">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(Sesion::token()) ?>">

            <div class="mb-4">
                <p class="eyebrow mb-1">Acceso seguro</p>

                <h1 class="h3 mb-1">
                    Recuperar contraseña
                </h1>

                <p class="text-muted mb-0">
                    Ingresa el correo asociado a tu cuenta.
                </p>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Correo electrónico
                </label>

                <input
                    class="form-control"
                    type="email"
                    name="correo"
                    required>
            </div>

            <button
                class="btn btn-primary w-100"
                type="submit">
                Generar código
            </button>

        </form>

        <?php if (!empty($success)): ?>

            <a
                class="btn btn-success w-100 mt-3"
                href="<?= BASE_URL ?>index.php?c=auth&a=restablecer">
                Continuar
            </a>

        <?php endif; ?>

        <div class="auth-footer">
            ¿Recordaste tu contraseña?

            <a href="<?= BASE_URL ?>index.php?c=auth&a=login">
                Volver al inicio de sesión
            </a>
        </div>

    </section>
</main>