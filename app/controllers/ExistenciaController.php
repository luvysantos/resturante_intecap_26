<?php

require_once __DIR__ . '/../models/Existencia.php';

class ExistenciaController
{
    private Existencia $model;

    public function __construct()
    {
        $this->model = new Existencia();
    }

  public function index()
{
    $search = $_GET['busqueda'] ?? '';
    $estado = $_GET['estado'] ?? '';
    $bodega = $_GET['bodega'] ?? '';
    $productoSeleccionado = $_GET['producto_resumen'] ?? '';

    $existencias = $this->model->getAll($search, $estado, $bodega);
    $bodegas = $this->model->getBodegas();
    $productos = $this->model->getProductos();

    $resumenProducto = null;
    if (!empty($productoSeleccionado)) {
        $resumenProducto = $this->model->getResumenProducto((int)$productoSeleccionado);
    }

    require_once __DIR__ . '/../views/existencias/index.php';
}

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
        }

        header('Location: index.php?url=existencia&ok=1');
        exit;
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST);
        }

        header('Location: index.php?url=existencia&ok=2');
        exit;
    }

    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['IdExistenciaProductos'])) {
            $this->model->cambiarEstado((int) $_POST['IdExistenciaProductos']);
        }

        header('Location: index.php?url=existencia&ok=3');
        exit;
    }
}