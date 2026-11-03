<?php
/**
 * Archivo:     app/model/Auditoria.php
 * Descripción: Registra las acciones del sistema en la tabla AUDITORIA.
 */
require_once APP_PATH . '/config/database.php';

class Auditoria
{
    /**
     * Registra una acción.
     * @param int      $idUsuario Usuario que la realizó
     * @param string   $tipo      Ej: CREAR_CATEGORIA, EDITAR_CATEGORIA, ELIMINAR_CATEGORIA
     * @param string   $descripcion Detalle de la acción
     * @param int|null $idTarea   Tarea relacionada (si aplica)
     */
    public static function registrar(int $idUsuario, string $tipo, string $descripcion, ?int $idTarea = null): void
    {
        $st = Database::conectar()->prepare('CALL sp_auditoria_registrar(?, ?, ?, ?)');
        $st->execute([$idUsuario, $idTarea, $tipo, $descripcion]);
        $st->closeCursor();
    }
}