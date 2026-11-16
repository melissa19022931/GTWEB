<?php
/**
 * Archivo:     app/model/Tarea.php
 * Descripción: Acceso a datos de tareas, colaboración (asignaciones) y calendario.
 *              Solo llama a procedimientos almacenados.
 */
require_once APP_PATH . '/model/Modelo.php';

class Tarea extends Modelo
{
    /**
     * Lista las tareas visibles para el usuario aplicando filtros (RF-08, RF-15).
     * @param array $f claves: q, categoria, estado, prioridad, desde, hasta, alcance
     */
    public function listar(int $idUsuario, bool $esAdmin, array $f): array
    {
        return $this->llamar('CALL sp_tarea_listar(?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $idUsuario,
            $esAdmin ? 1 : 0,
            ($f['q'] ?? '') !== '' ? $f['q'] : null,
            ($f['categoria'] ?? 0) > 0 ? $f['categoria'] : null,
            ($f['estado'] ?? '') !== '' ? $f['estado'] : null,
            ($f['prioridad'] ?? '') !== '' ? $f['prioridad'] : null,
            $f['desde'] ?? null,
            $f['hasta'] ?? null,
            $f['alcance'] ?? 'todas',
        ]);
    }

    /** Resultado: OK | CATEGORIA_INVALIDA (más id_tarea). */
    public function crear(int $idUsuario, int $idCategoria, string $titulo, string $descripcion, string $prioridad, ?string $fechaLimite): array
    {
        return $this->una('CALL sp_tarea_crear(?, ?, ?, ?, ?, ?)', [
            $idUsuario, $idCategoria, $titulo, $descripcion, $prioridad, $fechaLimite,
        ]);
    }

    /** Resultado: OK | NO_EXISTE | SIN_PERMISO | CATEGORIA_INVALIDA. */
    public function editar(int $id, int $idUsuario, bool $esAdmin, int $idCategoria, string $titulo, string $descripcion, string $prioridad, ?string $fechaLimite): array
    {
        return $this->una('CALL sp_tarea_editar(?, ?, ?, ?, ?, ?, ?, ?)', [
            $id, $idUsuario, $esAdmin ? 1 : 0, $idCategoria, $titulo, $descripcion, $prioridad, $fechaLimite,
        ]);
    }

    /** Resultado: OK (más titulo) | NO_EXISTE | SIN_PERMISO. */
    public function cambiarEstado(int $id, int $idUsuario, bool $esAdmin, string $estado): array
    {
        return $this->una('CALL sp_tarea_estado(?, ?, ?, ?)', [$id, $idUsuario, $esAdmin ? 1 : 0, $estado]);
    }

    /** Resultado: OK (más titulo) | NO_EXISTE | SIN_PERMISO. */
    public function eliminar(int $id, int $idUsuario, bool $esAdmin): array
    {
        return $this->una('CALL sp_tarea_eliminar(?, ?, ?)', [$id, $idUsuario, $esAdmin ? 1 : 0]);
    }

    // ---------- Colaboración (RF-09, RF-16) ----------

    /** Usuarios activos que se pueden asignar a una tarea. */
    public function usuariosAsignables(): array
    {
        return $this->llamar('CALL sp_usuario_asignables()');
    }

    /** Colaboradores de una tarea (vacío si el usuario no tiene acceso a ella). */
    public function asignados(int $idTarea, int $idUsuario, bool $esAdmin): array
    {
        return $this->llamar('CALL sp_asignacion_listar(?, ?, ?)', [$idTarea, $idUsuario, $esAdmin ? 1 : 0]);
    }

    /** Resultado: OK (titulo, usuario) | NO_EXISTE | SIN_PERMISO | USUARIO_INVALIDO | ES_PROPIETARIO | DUPLICADO. */
    public function asignar(int $idTarea, int $idUsuario, bool $esAdmin, int $idAsignado): array
    {
        return $this->una('CALL sp_asignacion_agregar(?, ?, ?, ?)', [$idTarea, $idUsuario, $esAdmin ? 1 : 0, $idAsignado]);
    }

    /** Resultado: OK (titulo, usuario) | NO_EXISTE | SIN_PERMISO | NO_ASIGNADO. */
    public function quitarAsignacion(int $idTarea, int $idUsuario, bool $esAdmin, int $idAsignado): array
    {
        return $this->una('CALL sp_asignacion_quitar(?, ?, ?, ?)', [$idTarea, $idUsuario, $esAdmin ? 1 : 0, $idAsignado]);
    }

    // ---------- Calendario (RF-17) ----------

    /** Tareas con fecha límite y recordatorios propios entre dos fechas (YYYY-MM-DD). */
    public function eventos(int $idUsuario, bool $esAdmin, string $desde, string $hasta): array
    {
        return $this->llamar('CALL sp_calendario_eventos(?, ?, ?, ?)', [$idUsuario, $esAdmin ? 1 : 0, $desde, $hasta]);
    }
}
