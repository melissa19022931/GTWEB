<?php
/**
 * Archivo:     app/controller/Controller.php
 * Descripción: Controlador base. Todos los controladores heredan de esta clase.
 *              Ofrece vistas con layout interno (privado) o externo (público),
 *              respuestas JSON para AJAX y redirecciones.
 */
class Controller
{
    /**
     * Muestra una vista dentro del layout (header + navbar + footer).
     *
     * @param string $vista     Ruta dentro de app/view, sin .php (ej: 'home/index')
     * @param array  $datos     Variables disponibles en la vista. Claves especiales:
     *                          'titulo', 'bodyClass' y 'scripts' (archivos .js de assets/js)
     * @param bool   $conNavbar true = layout interno; false = layout externo
     */
    protected function vista(string $vista, array $datos = [], bool $conNavbar = true): void
    {
        extract($datos);
        require APP_PATH . '/views/layout/header.php';
        if ($conNavbar) {
            require APP_PATH . '/views/layout/navbar.php';
        }
        require APP_PATH . '/views/' . $vista . '.php';
        require APP_PATH . '/views/layout/footer.php';
    }

    /** Layout interno: páginas privadas, con menú lateral y barra superior. */
    protected function vistaInterna(string $vista, array $datos = []): void
    {
        $this->vista($vista, $datos, true);
    }

    /** Layout externo: páginas públicas (login, registro, recuperación), sin menú. */
    protected function vistaExterna(string $vista, array $datos = []): void
    {
        $datos['bodyClass'] = 'auth-body';
        $this->vista($vista, $datos, false);
    }

    /** Responde en JSON (para llamadas AJAX) y termina la petición. */
    protected function json(array $datos, int $codigo = 200): void
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Indica si la petición viene de jQuery AJAX (envía X-Requested-With). */
    protected function esAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    /** Redirige a otra acción del sistema. */
    protected function redirigir(string $controlador, string $accion = 'index'): void
    {
        header('Location: ' . BASE_URL . "index.php?c=$controlador&a=$accion");
        exit;
    }
}
