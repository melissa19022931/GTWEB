<?php
/**
 * Archivo: app/model/Usuario.php
 * Descripción: Acceso a datos de usuarios.
 */
require_once APP_PATH . '/config/database.php';

class Usuario
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    private function llamar(string $sql, array $params = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        $filas = $st->fetchAll();
        $st->closeCursor();

        return $filas;
    }

    public function porCorreo(string $correo): ?array
    {
        return $this->llamar(
            'CALL sp_usuario_por_correo(?)',
            [$correo]
        )[0] ?? null;
    }

    public function porId(int $id): ?array
    {
        return $this->llamar(
            'CALL sp_usuario_por_id(?)',
            [$id]
        )[0] ?? null;
    }

    public function crear(string $nombre, string $correo, string $contrasena): array
    {
        return $this->llamar(
            'CALL sp_usuario_crear(?, ?, ?)',
            [$nombre, $correo, $contrasena]
        )[0];
    }

    public function actualizarClave(int $id, string $contrasena): array
    {
        return $this->llamar(
            'CALL sp_usuario_actualizar_clave(?, ?)',
            [$id, $contrasena]
        )[0];
    }

    public function crearRecuperacion(int $idUsuario, string $token): array
    {
        return $this->llamar(
            'CALL sp_recuperacion_crear(?, ?)',
            [$idUsuario, $token]
        )[0];
    }

    public function validarRecuperacion(string $correo, string $token): ?array
    {
        return $this->llamar(
            'CALL sp_recuperacion_validar(?, ?)',
            [$correo, $token]
        )[0] ?? null;
    }

    public function utilizarRecuperacion(int $idRecuperacion): array
    {
        return $this->llamar(
            'CALL sp_recuperacion_utilizar(?)',
            [$idRecuperacion]
        )[0];
    }
}