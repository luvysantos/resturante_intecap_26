<?php

require_once __DIR__ . '/../models/Receta.php';

class RecetaController
{
    private Receta $model;

    public function __construct()
    {
        $this->model = new Receta();
    }

    public function index()
    {
        $search = $_GET['busqueda'] ?? '';
        $estado = $_GET['estado'] ?? '';
        $clasificacion = $_GET['clasificacion'] ?? '';

        $recetas = $this->model->getAll($search, $estado, $clasificacion);
        $clasificaciones = $this->model->getClasificaciones();
        $origenes = $this->model->getOrigenes();

        require_once __DIR__ . '/../views/receta/index.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = $_POST;

            if (!empty($data['NombreReceta']) && !empty($data['NumeroPorcionesReceta'])) {
                $this->model->create($data);
            }
        }

        header('Location: index.php?url=receta&ok=1');
        exit;
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = $_POST;

            if (!empty($data['IdReceta'])) {
                $this->model->update($data);
            }
        }

        header('Location: index.php?url=receta&ok=2');
        exit;
    }

    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id = $_POST['IdReceta'] ?? 0;

            if ($id > 0) {
                $this->model->cambiarEstado($id);
            }
        }

        header('Location: index.php?url=receta&ok=3');
        exit;
    }

    // 🔥 AUTOCOMPLETE PRODUCTO
   public function buscarProductoAjax()
{
    header('Content-Type: application/json; charset=utf-8');

    $q = trim($_GET['q'] ?? '');

    if ($q === '') {
        echo json_encode([]);
        exit;
    }

    echo json_encode($this->model->buscarProductoAjax($q));
    exit;
}

    // 🔥 LISTAR DETALLE RECETA
    public function detalleAjax()
    {
        header('Content-Type: application/json');

        $id = $_GET['id'] ?? 0;

        if ($id > 0) {
            echo json_encode($this->model->getDetalle($id));
        } else {
            echo json_encode([]);
        }

        exit;
    }

    // 🔥 AGREGAR INGREDIENTE
  public function agregarDetalle()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = [
            'IdReceta' => (int)($_POST['IdReceta'] ?? 0),
            'IdProducto' => (int)($_POST['IdProducto'] ?? 0),
            'CantidadUtilizadaDetalleReceta' => (float)($_POST['CantidadUtilizadaDetalleReceta'] ?? 0),
            'UnidadMedidaUtilizadaDetalleReceta' => trim($_POST['UnidadMedidaUtilizadaDetalleReceta'] ?? ''),
            'EspecificacionesTDetalleReceta' => trim($_POST['EspecificacionesTDetalleReceta'] ?? ''),
            'CantidadMerma' => (float)($_POST['CantidadMerma'] ?? 0),
        ];

        if (
            $data['IdReceta'] > 0 &&
            $data['IdProducto'] > 0 &&
            $data['CantidadUtilizadaDetalleReceta'] > 0
        ) {
            $this->model->agregarDetalle($data);
        }

        if (!empty($_POST['ajax'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok' => true,
                'message' => 'Ingrediente agregado correctamente.',
                'IdReceta' => $data['IdReceta']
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

        $idDetalle = (int)($_POST['IdDetalleReceta'] ?? 0);
        $idReceta = (int)($_POST['IdReceta'] ?? 0);

        if ($idDetalle > 0) {
            $this->model->quitarDetalle($idDetalle);
        }

        if (!empty($_POST['ajax'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'ok' => true,
                'message' => 'Ingrediente quitado correctamente.',
                'IdReceta' => $idReceta
            ]);
            exit;
        }
    }

    header('Location: index.php?url=receta&ok=5');
    exit;
}
}