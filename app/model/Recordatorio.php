<?php
/**
 * Archivo:     app/model/Recordatorio.php
 * Descripción: Acceso a datos de recordatorios (RF-06). Solo llama a procedimientos almacenados.
 */
require_once APP_PATH . '/model/Modelo.php';

class Recordatorio extends Modelo
{
    /** Resultado: OK (id_recordatorio, titulo) | NO_EXISTE. */
    public function crear(int $idTarea, int $idUsuario, bool $esAdmin, string $fechaHora, string $mensaje): array
    {
        return $this->una('CALL sp_recordatorio_crear(?, ?, ?, ?, ?)', [
            $idTarea, $idUsuario, $esAdmin ? 1 : 0, $fechaHora, $mensaje,
        ]);
    }

    /** Recordatorios propios de una tarea. */
    public function listarDeTarea(int $idTarea, int $idUsuario): array
    {
        return $this->llamar('CALL sp_recordatorio_listar(?, ?)', [$idTarea, $idUsuario]);
    }

    /** Resultado: OK (id_tarea) | NO_EXISTE. */
    public function eliminar(int $id, int $idUsuario): array
    {
        return $this->una('CALL sp_recordatorio_eliminar(?, ?)', [$id, $idUsuario]);
    }

    /** No leídos vencidos o que vencen en las próximas 24 horas (campana del navbar). */
    public function pendientes(int $idUsuario): array
    {
        return $this->llamar('CALL sp_recordatorio_pendientes(?)', [$idUsuario]);
    }

    public function marcarLeido(int $id, int $idUsuario): void
    {
        $this->llamar('CALL sp_recordatorio_leer(?, ?)', [$id, $idUsuario]);
    }

    public function marcarTodosLeidos(int $idUsuario): void
    {
        $this->llamar('CALL sp_recordatorio_leer_todos(?)', [$idUsuario]);
    }
}
