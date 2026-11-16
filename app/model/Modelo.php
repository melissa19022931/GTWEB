<?php
/**
 * Archivo:     app/model/Modelo.php
 * Descripción: Clase base de los modelos. Solo llama a procedimientos almacenados.
 */
require_once APP_PATH . '/config/database.php';

abstract class Modelo
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::conectar();
    }

    /** Ejecuta un CALL y devuelve todas las filas del resultado ([] si no hay). */
    protected function llamar(string $sql, array $params = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        $filas = $st->columnCount() > 0 ? $st->fetchAll() : [];
        $st->closeCursor();
        return $filas;
    }

    /** Ejecuta un CALL y devuelve solo la primera fila ([] si no hay). */
    protected function una(string $sql, array $params = []): array
    {
        return $this->llamar($sql, $params)[0] ?? [];
    }
}