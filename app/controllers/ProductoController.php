<?php

require_once __DIR__ . '/../models/Producto.php';

class ProductoController
{
    private Producto $model;

    public function __construct()
    {
        $this->model = new Producto();
    }

    public function index()
    {
        $search = $_GET['busqueda'] ?? '';
        $estado = $_GET['estado'] ?? '';
        $tipo = $_GET['tipo'] ?? '';

        $productos = $this->model->getAll($search, $estado, $tipo);
        $tipos = $this->model->getTiposProducto();
        $presentaciones = $this->model->getPresentaciones();

        require_once __DIR__ . '/../views/productos/index.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
        }

        header('Location: index.php?url=producto&ok=1');
        exit;
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST);
        }

        header('Location: index.php?url=producto&ok=2');
        exit;
    }

    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['IdProducto'])) {
            $this->model->cambiarEstado((int)$_POST['IdProducto']);
        }

        header('Location: index.php?url=producto&ok=3');
        exit;
    }
}