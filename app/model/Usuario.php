<?php
/**
 * Archivo:     app/model/Usuario.php
 * Descripción: Acceso a datos de usuarios para el login, el registro y el cambio de
 *              contraseña. Solo llama a procedimientos almacenados.
 *              La verificación de la contraseña se hace aquí con password_verify,
 *              porque el hash es bcrypt y MySQL no puede compararlo.
 */
require_once APP_PATH . '/model/Modelo.php';

class Usuario extends Modelo
{
    /**
     * Busca un usuario por correo. Devuelve id_usuario, nombre, correo, contrasena
     * (hash), activo y rol ('Administrador' | 'Usuario'), o null si no existe.
     */
    public function porCorreo(string $correo): ?array
    {
        $fila = $this->una('CALL sp_usuario_por_correo(?)', [$correo]);
        return $fila ?: null;
    }

    /** Crea un usuario con rol 'Usuario'. Resultado: OK | DUPLICADO. */
    public function crear(string $nombre, string $correo, string $hash): array
    {
        return $this->una('CALL sp_usuario_crear(?, ?, ?)', [$nombre, $correo, $hash]);
    }

    /**
     * Cambia la contraseña de un usuario.
     * @param string $actual    Contraseña actual en texto (se verifica contra el hash guardado)
     * @param string $hashNuevo Hash bcrypt de la contraseña nueva
     * Resultado: OK | CLAVE_INCORRECTA | NO_EXISTE.
     */
    public function cambiarClave(int $id, string $actual, string $hashNuevo): array
    {
        $u = $this->una('CALL sp_usuario_por_id(?)', [$id]);
        if (!$u) {
            return ['resultado' => 'NO_EXISTE'];
        }
        if (!password_verify($actual, $u['contrasena'])) {
            return ['resultado' => 'CLAVE_INCORRECTA'];
        }
        return $this->una('CALL sp_usuario_actualizar_clave(?, ?)', [$id, $hashNuevo]);
    }

    public function crearRecuperacion(int $id, string $hash): array
    {
        return $this->una('CALL sp_recuperacion_crear(?, ?)', [$id, $hash]);
    }

    public function validarRecuperacion(string $correo): array
    {
        return $this->una('CALL sp_recuperacion_validar(?)', [$correo]);
    }

    public function utilizarRecuperacion(int $id, int $recuperacion, string $hash): array
    {
        return $this->una('CALL sp_recuperacion_utilizar(?, ?, ?)', [$id, $recuperacion, $hash]);
    }
}