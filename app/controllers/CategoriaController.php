<?php

require_once 'app/models/Categoria.php';

class CategoriaController
{
    private $categoria;

    public function __construct($conexion)
    {
        $this->categoria = new Categoria($conexion);
    }

    public function index()
    {
        $categorias = $this->categoria->listar();

        require_once 'app/views/categorias/index.php';
    }
}