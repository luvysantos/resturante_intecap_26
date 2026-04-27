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
    $unidades = $this->model->getUnidadesMedida();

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

    public function buscarAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        $q = trim($_GET['q'] ?? '');

        if ($q === '') {
            echo json_encode([]);
            exit;
        }

        $resultados = $this->model->buscarAjax($q);
        echo json_encode($resultados);
        exit;
    }

    public function guardarAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'ok' => false,
                'message' => 'Método no permitido.'
            ]);
            exit;
        }

        $data = [
            'NombreProducto' => trim($_POST['NombreProducto'] ?? ''),
            'CodigoBarrasProducto' => trim($_POST['CodigoBarrasProducto'] ?? ''),
            'DescripcionProducto' => trim($_POST['DescripcionProducto'] ?? ''),
            'IdTipoProducto' => (int)($_POST['IdTipoProducto'] ?? 0),
            'IdPresentacionProducto' => (int)($_POST['IdPresentacionProducto'] ?? 0),
            'FactorConversionProducto' => ($_POST['FactorConversionProducto'] ?? '') !== '' ? (float)$_POST['FactorConversionProducto'] : 0,
            'IdUnidadControl' => ($_POST['IdUnidadControl'] ?? '') !== '' ? (int)$_POST['IdUnidadControl'] : 0,
        ];

        if ($data['NombreProducto'] === '') {
            echo json_encode([
                'ok' => false,
                'message' => 'Debes ingresar el nombre del producto.'
            ]);
            exit;
        }

        if ($data['IdTipoProducto'] <= 0) {
            echo json_encode([
                'ok' => false,
                'message' => 'Debes seleccionar el tipo de producto.'
            ]);
            exit;
        }

        if ($data['IdPresentacionProducto'] <= 0) {
            echo json_encode([
                'ok' => false,
                'message' => 'Debes seleccionar la presentación.'
            ]);
            exit;
        }

        try {
            $idNuevo = $this->model->createAndReturnId($data);
            $producto = $this->model->getById($idNuevo);

            echo json_encode([
                'ok' => true,
                'message' => 'Producto creado correctamente.',
                'producto' => $producto
            ]);
            exit;
        } catch (Throwable $e) {
            echo json_encode([
                'ok' => false,
                'message' => 'No fue posible guardar el producto.'
            ]);
            exit;
        }
    }
}
