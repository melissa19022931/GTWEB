<?php
/**
 * Archivo:     app/controller/Controller.php
 * Descripción: Controlador base. Todos los controladores heredan de esta clase.
 */
class Controller
{
    /**
     * Muestra una vista dentro del layout (header + navbar + footer).
     *
     * @param string $vista    Ruta dentro de app/view, sin .php (ej: 'home/index')
     * @param array  $datos    Variables disponibles en la vista
     * @param bool   $conNavbar false en login, registro y recuperación
     */
    protected function vista(string $vista, array $datos = [], bool $conNavbar = true): void
    {
        extract($datos);
        require APP_PATH . '/view/layout/header.php';
        if ($conNavbar) {
            require APP_PATH . '/view/layout/navbar.php';
        }
        require APP_PATH . '/view/' . $vista . '.php';
        require APP_PATH . '/view/layout/footer.php';
    }

    /** Redirige a otra acción del sistema. */
    protected function redirigir(string $controlador, string $accion = 'index'): void
    {
        header('Location: ' . BASE_URL . "index.php?c=$controlador&a=$accion");
        exit;
    }
}
