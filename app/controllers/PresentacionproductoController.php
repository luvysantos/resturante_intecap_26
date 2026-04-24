<?php
require_once __DIR__ . '/../models/PresentacionProducto.php';

class PresentacionproductoController
{
    public function index()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $busqueda = trim($_GET['busqueda'] ?? '');
        $estado   = trim($_GET['estado'] ?? 'Todos');

        $presentaciones = PresentacionProducto::listar($busqueda, $estado);
        $total = PresentacionProducto::contar();
        $activos = PresentacionProducto::contarActivos();
        $inactivos = PresentacionProducto::contarInactivos();

        require_once __DIR__ . '/../views/presentacionproducto/index.php';
    }

    public function guardar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $cantidadBase = trim($_POST['cantidad_base'] ?? '');

        if ($nombre === '') {
            $_SESSION['error'] = 'Debes ingresar el nombre de la presentación.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if (mb_strlen($nombre) > 100) {
            $_SESSION['error'] = 'El nombre no puede exceder 100 caracteres.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if (mb_strlen($descripcion) > 150) {
            $_SESSION['error'] = 'La descripción no puede exceder 150 caracteres.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if ($cantidadBase === '' || !is_numeric($cantidadBase) || (float)$cantidadBase <= 0) {
            $_SESSION['error'] = 'Debes ingresar una cantidad de unidad base válida y mayor a 0.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if (PresentacionProducto::existeNombre($nombre)) {
            $_SESSION['error'] = 'Ya existe una presentación con ese nombre.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        PresentacionProducto::guardar($nombre, $descripcion, (float)$cantidadBase);

        $_SESSION['success'] = 'Presentación creada correctamente.';
        header('Location: index.php?url=presentacionproducto/index');
        exit;
    }

    public function actualizar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $cantidadBase = trim($_POST['cantidad_base'] ?? '');

        if ($id <= 0) {
            $_SESSION['error'] = 'Registro no válido.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if ($nombre === '') {
            $_SESSION['error'] = 'Debes ingresar el nombre de la presentación.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if (mb_strlen($nombre) > 100) {
            $_SESSION['error'] = 'El nombre no puede exceder 100 caracteres.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if (mb_strlen($descripcion) > 150) {
            $_SESSION['error'] = 'La descripción no puede exceder 150 caracteres.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if ($cantidadBase === '' || !is_numeric($cantidadBase) || (float)$cantidadBase <= 0) {
            $_SESSION['error'] = 'Debes ingresar una cantidad de unidad base válida y mayor a 0.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        if (PresentacionProducto::existeNombre($nombre, $id)) {
            $_SESSION['error'] = 'Ya existe otra presentación con ese nombre.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        PresentacionProducto::actualizar($id, $nombre, $descripcion, (float)$cantidadBase);

        $_SESSION['success'] = 'Presentación actualizada correctamente.';
        header('Location: index.php?url=presentacionproducto/index');
        exit;
    }

    public function cambiarEstado()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $estado = (int)($_POST['estado'] ?? -1);

        if ($id <= 0 || !in_array($estado, [0, 1], true)) {
            $_SESSION['error'] = 'Datos inválidos para cambiar estado.';
            header('Location: index.php?url=presentacionproducto/index');
            exit;
        }

        PresentacionProducto::cambiarEstado($id, $estado);

        $_SESSION['success'] = $estado === 1
            ? 'Presentación activada correctamente.'
            : 'Presentación inactivada correctamente.';

        header('Location: index.php?url=presentacionproducto/index');
        exit;
    }
}