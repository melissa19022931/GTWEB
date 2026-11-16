<?php
/**
 * Archivo:     app/model/Historial.php
 * Descripción: Lectura del historial de acciones (tabla AUDITORIA) para RF-10.
 *              Solo llama a procedimientos almacenados.
 */
require_once APP_PATH . '/model/Modelo.php';

class Historial extends Modelo
{
    public function listar(int $idUsuario, bool $esAdmin, string $buscar, string $accion, bool $soloTareas, int $limite, int $offset): array
    {
        return $this->llamar('CALL sp_historial_listar(?, ?, ?, ?, ?, ?, ?)', [
            $idUsuario,
            $esAdmin ? 1 : 0,
            $buscar !== '' ? $buscar : null,
            $accion !== '' ? $accion : null,
            $soloTareas ? 1 : 0,
            $limite,
            $offset,
        ]);
    }

    public function contar(int $idUsuario, bool $esAdmin, string $buscar, string $accion, bool $soloTareas): int
    {
        $r = $this->una('CALL sp_historial_contar(?, ?, ?, ?, ?)', [
            $idUsuario,
            $esAdmin ? 1 : 0,
            $buscar !== '' ? $buscar : null,
            $accion !== '' ? $accion : null,
            $soloTareas ? 1 : 0,
        ]);
        return (int)($r['total'] ?? 0);
    }
}
