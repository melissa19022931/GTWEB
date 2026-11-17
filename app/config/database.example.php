<?php
/**
 * Archivo:     app/config/database.example.php
 * Descripción: Plantilla de conexión a MySQL con PDO.
 * IMPORTANTE:  Copiar este archivo como database.php y colocar las credenciales
 *              propias. database.php NO se sube a Git (ver .gitignore).
 */
class Database
{
    private static ?PDO $conexion = null;

    /** Devuelve una única conexión PDO reutilizable. */
    public static function conectar(): PDO
    {
        if (self::$conexion === null) {
            self::$conexion = new PDO(
                'mysql:host=localhost;port=3307;dbname=gestor_tareas;charset=utf8mb4',
                'root',
                '',
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        return self::$conexion;
    }
}
