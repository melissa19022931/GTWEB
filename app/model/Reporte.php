<?php
/**
 * Archivo:     app/model/Reporte.php
 * Descripción: Datos agregados para reportes de progreso (RF-07) y el panel de inicio.
 *              Solo llama a procedimientos almacenados.
 */
require_once APP_PATH . '/model/Modelo.php';

class Reporte extends Modelo
{
    /** Totales por estado. Siempre devuelve enteros (0 si no hay tareas). */
    public function resumen(int $idUsuario, bool $esAdmin): array
    {
        $r = $this->una('CALL sp_reporte_resumen(?, ?)', [$idUsuario, $esAdmin ? 1 : 0]);
        $claves = ['total', 'pendientes', 'en_progreso', 'completadas', 'vencidas'];
        $salida = [];
        foreach ($claves as $k) {
            $salida[$k] = (int)($r[$k] ?? 0);
        }
        return $salida;
    }

    /** Total y completadas por categoría. */
    public function porCategoria(int $idUsuario, bool $esAdmin): array
    {
        return $this->llamar('CALL sp_reporte_por_categoria(?, ?)', [$idUsuario, $esAdmin ? 1 : 0]);
    }

    /** Total y completadas por prioridad (Alta, Media, Baja). */
    public function porPrioridad(int $idUsuario, bool $esAdmin): array
    {
        return $this->llamar('CALL sp_reporte_por_prioridad(?, ?)', [$idUsuario, $esAdmin ? 1 : 0]);
    }

    /**
     * Completadas por mes en los últimos 6 meses. Rellena con 0 los meses sin datos.
     * @return array<int, array{mes:string, total:int}>
     */
    public function completadasPorMes(int $idUsuario, bool $esAdmin): array
    {
        $filas = $this->llamar('CALL sp_reporte_completadas_mes(?, ?)', [$idUsuario, $esAdmin ? 1 : 0]);
        $datos = [];
        foreach ($filas as $f) {
            $datos[$f['mes']] = (int)$f['total'];
        }
        $salida = [];
        $primero = new DateTime('first day of this month');
        $primero->modify('-5 months');
        for ($i = 0; $i < 6; $i++) {
            $clave = $primero->format('Y-m');
            $salida[] = ['mes' => $clave, 'total' => $datos[$clave] ?? 0];
            $primero->modify('+1 month');
        }
        return $salida;
    }

    /** Próximas tareas por vencer (máximo 6). */
    public function proximas(int $idUsuario, bool $esAdmin): array
    {
        return $this->llamar('CALL sp_home_proximas(?, ?)', [$idUsuario, $esAdmin ? 1 : 0]);
    }
}
