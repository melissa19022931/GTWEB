<?php
/**
 * Archivo:     app/helper/Sesion.php
 * Descripción: Funciones de apoyo para manejar la sesión y los roles.
 */
class Sesion
{
    /** Guarda los datos del usuario al iniciar sesión. */
    public static function iniciar(array $usuario): void
    {
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre']     = $usuario['nombre'];
        $_SESSION['rol']        = $usuario['rol'];     // 'Administrador' o 'Usuario'
        $_SESSION['ultimo']     = time();
    }

    /** Indica si hay un usuario autenticado y la sesión no expiró. */
    public static function activa(): bool
    {
        if (empty($_SESSION['id_usuario'])) {
            return false;
        }
        if (time() - ($_SESSION['ultimo'] ?? 0) > SESSION_TIMEOUT) {
            self::cerrar();
            return false;
        }
        $_SESSION['ultimo'] = time();
        return true;
    }

    public static function nombre(): string { return $_SESSION['nombre'] ?? ''; }
    public static function rol(): string    { return $_SESSION['rol'] ?? ''; }
    public static function esAdmin(): bool  { return self::rol() === 'Administrador'; }

    /** Redirige al login si no hay sesión. */
    public static function requerirLogin(): void
    {
        if (!self::activa()) {
            header('Location: ' . BASE_URL . 'index.php?c=auth&a=login');
            exit;
        }
    }

    /** Redirige al inicio si el usuario no es administrador. */
    public static function requerirAdmin(): void
    {
        self::requerirLogin();
        if (!self::esAdmin()) {
            header('Location: ' . BASE_URL . 'index.php?c=home&a=index');
            exit;
        }
    }

    /** Destruye la sesión (cerrar sesión). */
    public static function cerrar(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}
