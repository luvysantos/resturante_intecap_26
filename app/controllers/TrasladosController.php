<?php

require_once __DIR__ . '/../models/Traslado.php';

class TrasladosController
{
    private Traslado $model;

    public function __construct()
    {
        $this->model = new Traslado();
    }

    public function index()
    {
        $traslados = $this->model->getAll();
        $total = $this->model->contarTotal();
        $activos = $this->model->contarActivos();

        require_once __DIR__ . '/../views/traslados/index.php';
    }

    public function nuevo()
    {
        $bodegas = $this->model->getBodegas();

        require_once __DIR__ . '/../views/traslados/nuevo.php';
    }

    public function guardar()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php?url=traslados/index');
        exit;
    }

    $idBodegaOrigen = (int)($_POST['IdBodegaOrigen'] ?? 0);
    $idBodegaDestino = (int)($_POST['IdBodegaDestino'] ?? 0);

    $productos = $_POST['IdProducto'] ?? [];
    $cantidades = $_POST['CantidadTraslado'] ?? [];
    $unidades = $_POST['IdUnidadMedida'] ?? [];

    if ($idBodegaOrigen <= 0 || $idBodegaDestino <= 0) {
        header('Location: index.php?url=traslados/nuevo&error=1');
        exit;
    }

    if ($idBodegaOrigen === $idBodegaDestino) {
        header('Location: index.php?url=traslados/nuevo&error=2');
        exit;
    }

    $detalle = [];

    for ($i = 0; $i < count($productos); $i++) {
        $idProducto = (int)($productos[$i] ?? 0);
        $cantidad = (float)($cantidades[$i] ?? 0);
        $idUnidad = (int)($unidades[$i] ?? 0);

        if ($idProducto > 0 && $cantidad > 0 && $idUnidad > 0) {
            $detalle[] = [
                'producto' => $idProducto,
                'cantidad' => $cantidad,
                'unidad' => $idUnidad
            ];
        }
    }

    if (empty($detalle)) {
        header('Location: index.php?url=traslados/nuevo&error=4');
        exit;
    }

    $encabezado = [
        'bodega_origen' => $idBodegaOrigen,
        'bodega_destino' => $idBodegaDestino
    ];

    try {
        $this->model->guardarTraslado($encabezado, $detalle);
        header('Location: index.php?url=traslados/index&ok=1');
        exit;
    } catch (Throwable $e) {
        header('Location: index.php?url=traslados/nuevo&error=3');
        exit;
    }
}

    public function productosPorBodega()
    {
        header('Content-Type: application/json');

        $idBodega = (int)($_GET['id_bodega'] ?? 0);

        if ($idBodega <= 0) {
            echo json_encode([]);
            return;
        }

        echo json_encode($this->model->productosPorBodega($idBodega));
    }

    public function unidadesPorProducto()
    {
        header('Content-Type: application/json');

        $idProducto = (int)($_GET['id_producto'] ?? 0);

        if ($idProducto <= 0) {
            echo json_encode([]);
            return;
        }

        echo json_encode($this->model->unidadesPorProducto($idProducto));
    }
}