<?php
require_once __DIR__ . '/../models/TipoProducto.php';

class TipoproductoController
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $busqueda = trim($_GET['busqueda'] ?? '');
        $estado   = trim($_GET['estado'] ?? 'Todos');

        $tipos = TipoProducto::listar($busqueda, $estado);
        $total = TipoProducto::contar();
        $activos = TipoProducto::contarActivos();
        $inactivos = TipoProducto::contarInactivos();

        require_once __DIR__ . '/../views/tipoproducto/index.php';
    }

    public function guardar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        $nombre = trim($_POST['nombre'] ?? '');

        if ($nombre === '') {
            $_SESSION['error'] = 'Debes ingresar el nombre del tipo de producto.';
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        if (mb_strlen($nombre) > 50) {
            $_SESSION['error'] = 'El nombre no puede exceder 50 caracteres.';
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        if (TipoProducto::existeNombre($nombre)) {
            $_SESSION['error'] = 'Ya existe un tipo de producto con ese nombre.';
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        TipoProducto::guardar($nombre);

        $_SESSION['success'] = 'Tipo de producto creado correctamente.';
        header('Location: index.php?url=tipoproducto/index');
        exit;
    }

    public function actualizar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');

        if ($id <= 0) {
            $_SESSION['error'] = 'Registro no válido.';
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        if ($nombre === '') {
            $_SESSION['error'] = 'Debes ingresar el nombre del tipo de producto.';
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        if (mb_strlen($nombre) > 50) {
            $_SESSION['error'] = 'El nombre no puede exceder 50 caracteres.';
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        if (TipoProducto::existeNombre($nombre, $id)) {
            $_SESSION['error'] = 'Ya existe otro tipo de producto con ese nombre.';
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        TipoProducto::actualizar($id, $nombre);

        $_SESSION['success'] = 'Tipo de producto actualizado correctamente.';
        header('Location: index.php?url=tipoproducto/index');
        exit;
    }

    public function cambiarEstado()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $estado = (int)($_POST['estado'] ?? -1);

        if ($id <= 0 || !in_array($estado, [0, 1], true)) {
            $_SESSION['error'] = 'Datos inválidos para cambiar estado.';
            header('Location: index.php?url=tipoproducto/index');
            exit;
        }

        TipoProducto::cambiarEstado($id, $estado);

        $_SESSION['success'] = $estado === 1
            ? 'Tipo de producto activado correctamente.'
            : 'Tipo de producto inactivado correctamente.';

        header('Location: index.php?url=tipoproducto/index');
        exit;
    }
}