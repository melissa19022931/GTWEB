<main class="admin-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        <h1 class="h3">
            Bienvenido, <?= htmlspecialchars(Sesion::nombre()) ?>
        </h1>

        <p class="text-muted">
            Has iniciado sesión correctamente en el Gestor de Tareas WEB.
        </p>

        <div class="card mt-4">
            <div class="card-body">

                <h5 class="card-title">
                    Información de la sesión
                </h5>

                <p>
                    <strong>Usuario:</strong>
                    <?= htmlspecialchars(Sesion::nombre()) ?>
                </p>

                <p>
                    <strong>Rol:</strong>
                    <?= htmlspecialchars(Sesion::rol()) ?>
                </p>

                <a
                    href="<?= BASE_URL ?>index.php?c=auth&a=logout"
                    class="btn btn-danger">
                    Cerrar sesión
                </a>

            </div>
        </div>

    </div>
</main>