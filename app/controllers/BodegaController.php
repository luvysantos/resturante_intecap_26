<?php

require_once __DIR__ . '/../models/Bodega.php';

class BodegaController
{
    private Bodega $model;

    public function __construct()
    {
        $this->model = new Bodega();
    }

    public function index()
    {
        $search = $_GET['busqueda'] ?? '';
        $estado = $_GET['estado'] ?? '';
        $tipo = $_GET['tipo'] ?? '';

        $bodegas = $this->model->getAll($search, $estado, $tipo);
        $tiposBodega = $this->model->getTiposBodega();

        require_once __DIR__ . '/../views/bodegas/index.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
        }

        header('Location: index.php?url=bodega&ok=1');
        exit;
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST);
        }

        header('Location: index.php?url=bodega&ok=2');
        exit;
    }

    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['IdBodega'])) {
            $this->model->cambiarEstado((int)$_POST['IdBodega']);
        }

        header('Location: index.php?url=bodega&ok=3');
        exit;
    }
}