<main class="admin-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="card">
                    <div class="card-body p-4">

                        <h1 class="h4 mb-1">
                            Cambiar contraseña
                        </h1>

                        <p class="text-muted mb-4">
                            Actualiza la contraseña de tu cuenta.
                        </p>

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
                            action="<?= BASE_URL ?>index.php?c=auth&a=cambiarClave">

                            <div class="mb-3">
                                <label class="form-label">
                                    Contraseña actual
                                </label>

                                <input
                                    type="password"
                                    name="actual"
                                    class="form-control"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    Nueva contraseña
                                </label>

                                <input
                                    type="password"
                                    name="nueva"
                                    class="form-control"
                                    minlength="6"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">
                                    Confirmar nueva contraseña
                                </label>

                                <input
                                    type="password"
                                    name="confirmar"
                                    class="form-control"
                                    minlength="6"
                                    required>
                            </div>

                            <button
                                type="submit"
                                class="btn btn-primary">
                                Guardar cambios
                            </button>

                            <a
                                href="<?= BASE_URL ?>index.php?c=home&a=index"
                                class="btn btn-secondary">
                                Volver
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</main>