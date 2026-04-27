<?php

require_once __DIR__ . '/../models/Menu.php';

class MenuController
{
    private Menu $model;

    public function __construct()
    {
        $this->model = new Menu();
    }

    public function index()
    {
        $search = $_GET['busqueda'] ?? '';
        $estado = $_GET['estado'] ?? '';
        $tipo = $_GET['tipo'] ?? '';

        $menus = $this->model->getAll($search, $estado, $tipo);
        $tiposServicio = $this->model->getTiposServicio();
        $recetas = $this->model->getRecetas();

        require_once __DIR__ . '/../views/menu/index.php';
    }

   public function guardar()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'NombrePlatoPrincipal' => trim($_POST['NombreMenu'] ?? ''),
            'DescripcionPlatoPrincipal' => trim($_POST['DescripcionPlatoPrincipal'] ?? ''),
            'FechaEncabezadoMenuPrincipal' => date('Y-m-d H:i:s'),
            'CantidadPorcionesEncabezadoMenuPrincipal' => (int)($_POST['CantidadPorcionesMenu'] ?? 0),
            'PrecioVentaEncabezadoMenu' => (float)($_POST['PrecioVentaMenu'] ?? 0),
            'IdTipoPlato' => (int)($_POST['IdTipoServicio'] ?? 0),
        ];

        if (
            $data['NombrePlatoPrincipal'] !== '' &&
            $data['CantidadPorcionesEncabezadoMenuPrincipal'] > 0 &&
            $data['IdTipoPlato'] > 0
        ) {
            $this->model->create($data);
        }
    }

    header('Location: index.php?url=menu&ok=1');
    exit;
}

public function buscarRecetaAjax()
{
    header('Content-Type: application/json; charset=utf-8');

    $q = trim($_GET['q'] ?? '');

    if ($q === '') {
        echo json_encode([]);
        exit;
    }

    echo json_encode($this->model->buscarRecetaAjax($q));
    exit;
}
    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'IdMenuPrincipal' => (int)($_POST['IdMenuPrincipal'] ?? 0),
                'NombrePlatoPrincipal' => trim($_POST['NombrePlatoPrincipal'] ?? ''),
                'DescripcionPlatoPrincipal' => trim($_POST['DescripcionPlatoPrincipal'] ?? ''),
                'FechaEncabezadoMenuPrincipal' => $_POST['FechaEncabezadoMenuPrincipal'] ?? date('Y-m-d H:i:s'),
                'CantidadPorcionesEncabezadoMenuPrincipal' => (int)($_POST['CantidadPorcionesEncabezadoMenuPrincipal'] ?? 0),
                'PrecioVentaEncabezadoMenu' => (float)($_POST['PrecioVentaEncabezadoMenu'] ?? 0),
                'IdTipoPlato' => (int)($_POST['IdTipoPlato'] ?? 0),
            ];

            if ($data['IdMenuPrincipal'] > 0 && $data['NombrePlatoPrincipal'] !== '') {
                $this->model->update($data);
            }
        }

        header('Location: index.php?url=menu&ok=2');
        exit;
    }

    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['IdMenuPrincipal'])) {
            $this->model->cambiarEstado((int)$_POST['IdMenuPrincipal']);
        }

        header('Location: index.php?url=menu&ok=3');
        exit;
    }

    public function detalleAjax()
    {
        header('Content-Type: application/json; charset=utf-8');

        $idMenu = (int)($_GET['id'] ?? 0);

        if ($idMenu <= 0) {
            echo json_encode([]);
            exit;
        }

        echo json_encode($this->model->getDetalle($idMenu));
        exit;
    }
public function agregarDetalle()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = $_POST;

        if (!empty($data['IdReceta']) && !empty($data['IdProducto'])) {
            $this->model->agregarDetalle($data);
        }

        if (!empty($_POST['ajax'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok' => true,
                'message' => 'Ingrediente agregado correctamente.'
            ]);
            exit;
        }
    }

    header('Location: index.php?url=receta&ok=4');
    exit;
}

public function quitarDetalle()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['IdDetalleReceta'] ?? 0;

        if ($id > 0) {
            $this->model->quitarDetalle((int)$id);
        }

        if (!empty($_POST['ajax'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok' => true,
                'message' => 'Ingrediente quitado correctamente.'
            ]);
            exit;
        }
    }

    header('Location: index.php?url=receta&ok=5');
    exit;
}
}