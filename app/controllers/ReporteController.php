<?php

require_once __DIR__ . '/../models/Existencia.php';

class ReporteController
{
    private Existencia $model;

    public function __construct()
    {
        $this->model = new Existencia();
    }

    public function index()
    {
        $productos = $this->model->getProductos();

        $productoSeleccionado = $_GET['producto_resumen'] ?? '';
        $resumenProducto = null;

        if (!empty($productoSeleccionado)) {
            $resumenProducto = $this->model->getResumenProducto((int)$productoSeleccionado);
        }

        require_once __DIR__ . '/../views/reportes/index.php';
    }
}