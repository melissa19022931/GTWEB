<main class="auth-page">
    <section class="auth-card">

        <a class="auth-brand" href="<?= BASE_URL ?>index.php?c=auth&a=login">
            <span class="brand-icon">
                <i class="bi bi-check2-square"></i>
            </span>

            <span>
                <strong>Gestor de Tareas</strong>
                <small>Define una nueva contraseña.</small>
            </span>
        </a>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form
            method="post"
            action="<?= BASE_URL ?>index.php?c=auth&a=restablecer">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars(Sesion::token()) ?>">

            <div class="mb-4">
                <p class="eyebrow mb-1">
                    Recuperación de cuenta
                </p>

                <h1 class="h3 mb-1">
                    Restablecer contraseña
                </h1>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Correo electrónico
                </label>

                <input
                    class="form-control"
                    type="email"
                    name="correo"
                    value="<?= htmlspecialchars($correo ?? '') ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Código de recuperación
                </label>

                <input
                    class="form-control"
                    type="text"
                    name="codigo"
                    maxlength="6"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Nueva contraseña
                </label>

                <input
                    class="form-control"
                    type="password"
                    name="nueva"
                    minlength="6"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    Confirmar nueva contraseña
                </label>

                <input
                    class="form-control"
                    type="password"
                    name="confirmar"
                    minlength="6"
                    required>
            </div>

            <button
                class="btn btn-primary w-100"
                type="submit">
                Restablecer contraseña
            </button>

        </form>

        <div class="auth-footer">
            <a href="<?= BASE_URL ?>index.php?c=auth&a=login">
                Volver al inicio de sesión
            </a>
        </div>

    </section>
</main>