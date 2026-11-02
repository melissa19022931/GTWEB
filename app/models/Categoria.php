<?php

class Categoria
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
    }

    public function listar()
    {
        $sql = "CALL sp_listar_categorias()";
        return $this->conexion->query($sql);
    }
}