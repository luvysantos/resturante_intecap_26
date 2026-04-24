<?php

require_once __DIR__ . '/../models/Ingreso.php';

class IngresoController
{
    private Ingreso $model;

    public function __construct()
    {
        $this->model = new Ingreso();
    }

    public function index()
    {
        $search = $_GET['busqueda'] ?? '';
        $estado = $_GET['estado'] ?? 'Todos';

        $ingresos = $this->model->getAll($search, $estado);
        $total = $this->model->contarTotal();
        $activos = $this->model->contarActivos();
        $inactivos = $this->model->contarInactivos();

        require_once __DIR__ . '/../views/ingresos/index.php';
    }

    public function nuevo()
{
    $bodegas = $this->model->getBodegas();
    $productos = $this->model->getProductos();

    require_once __DIR__ . '/../models/Producto.php';
    $productoModel = new Producto();
    $tipos = $productoModel->getTiposProducto();
    $presentaciones = $productoModel->getPresentaciones();

    require_once __DIR__ . '/../views/ingresos/nuevo.php';
}

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=ingreso/index');
            exit;
        }

        $numero = trim($_POST['NoRequisicionEncabezadoIngresoProducto'] ?? '');
        $fecha = $_POST['FechaEncabezadoIngresoProducto'] ?? date('Y-m-d\TH:i');
        $idBodega = (int)($_POST['IdBodega'] ?? 0);

        $productos = $_POST['IdProducto'] ?? [];
        $cantidades = $_POST['CantidadDetalle'] ?? [];
        $precios = $_POST['PrecioUnitario'] ?? [];
        $caducidades = $_POST['FechaCaducidad'] ?? [];

        if ($numero === '' || $idBodega <= 0) {
            header('Location: index.php?url=ingreso/nuevo&error=1');
            exit;
        }

        $detalle = [];
        $totalDocumento = 0;

        for ($i = 0; $i < count($productos); $i++) {
            $idProducto = (int)($productos[$i] ?? 0);
            $cantidad = (float)($cantidades[$i] ?? 0);
            $precio = (float)($precios[$i] ?? 0);
            $fechaCaducidad = trim($caducidades[$i] ?? '');

            if ($idProducto > 0 && $cantidad > 0) {
                $detalle[] = [
                    'producto' => $idProducto,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'fechaCaducidad' => $fechaCaducidad !== '' ? $fechaCaducidad : null
                ];

                $totalDocumento += ($cantidad * $precio);
            }
        }

        if (empty($detalle)) {
            header('Location: index.php?url=ingreso/nuevo&error=2');
            exit;
        }

        $encabezado = [
            'fecha' => date('Y-m-d H:i:s', strtotime($fecha)),
            'total' => $totalDocumento,
            'numero' => $numero,
            'bodega' => $idBodega
        ];

        try {
            $this->model->guardarIngreso($encabezado, $detalle);
            header('Location: index.php?url=ingreso/index&ok=1');
            exit;
        } catch (Throwable $e) {
            header('Location: index.php?url=ingreso/nuevo&error=3');
            exit;
        }
    }

    public function ver()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?url=ingreso/index');
            exit;
        }

        $lista = $this->model->getAll();
        $encabezado = null;

        foreach ($lista as $item) {
            if ((int)$item['IdEncabezadoIngresoProducto'] === $id) {
                $encabezado = $item;
                break;
            }
        }

        if (!$encabezado) {
            header('Location: index.php?url=ingreso/index');
            exit;
        }

        $detalle = $this->model->getDetalleByEncabezado($id);

        require_once __DIR__ . '/../views/ingresos/ver.php';
    }

    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['IdEncabezadoIngresoProducto'] ?? 0);
            if ($id > 0) {
                $this->model->cambiarEstado($id);
            }
        }

        header('Location: index.php?url=ingreso/index&ok=2');
        exit;
    }
    
}