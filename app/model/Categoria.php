<?php
/**
 * Archivo:     app/model/Categoria.php
 * Descripción: Acceso a datos de categorías. Solo llama a procedimientos almacenados.
 */
require_once APP_PATH . '/config/database.php';

class Categoria
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    /** Ejecuta un CALL y devuelve todas las filas del resultado. */
    private function llamar(string $sql, array $params = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        $filas = $st->fetchAll();
        $st->closeCursor();
        return $filas;
    }

    /** Lista todas las categorías con su total de tareas. */
    public function listar(): array
    {
        return $this->llamar('CALL sp_categoria_listar()');
    }

    /** Devuelve una categoría o null si no existe. */
    public function obtener(int $id): ?array
    {
        return $this->llamar('CALL sp_categoria_obtener(?)', [$id])[0] ?? null;
    }

    /** Crea una categoría. Devuelve ['resultado' => 'OK'|'DUPLICADO', 'id_categoria' => n]. */
    public function crear(string $nombre, string $descripcion): array
    {
        return $this->llamar('CALL sp_categoria_crear(?, ?)', [$nombre, $descripcion])[0];
    }

    /** Edita una categoría. Resultado: OK | DUPLICADO | NO_EXISTE. */
    public function editar(int $id, string $nombre, string $descripcion): array
    {
        return $this->llamar('CALL sp_categoria_editar(?, ?, ?)', [$id, $nombre, $descripcion])[0];
    }

    /** Elimina una categoría sin tareas. Resultado: OK | NO_EXISTE | PROTEGIDA | CON_TAREAS. */
    public function eliminar(int $id): array
    {
        return $this->llamar('CALL sp_categoria_eliminar(?)', [$id])[0];
    }

    /** Reasigna las tareas a otra categoría y elimina la original. */
    public function reasignarYEliminar(int $id, int $destino): array
    {
        return $this->llamar('CALL sp_categoria_reasignar_eliminar(?, ?)', [$id, $destino])[0];
    }
}
