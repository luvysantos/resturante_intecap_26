<?php

class PresentacionProducto
{
    public static function listar($busqueda = '', $estado = 'Todos')
    {
        $sql = "CALL sp_presentacionproducto_listar(?, ?)";
        $stmt = DB::q($sql, [$busqueda, $estado]);
        $data = $stmt->fetchAll(PDO::FETCH_OBJ);
        $stmt->closeCursor();
        return $data;
    }

    public static function contar()
    {
        $sql = "SELECT COUNT(*) AS total FROM presentacionproducto";
        $row = DB::q($sql)->fetch(PDO::FETCH_OBJ);
        return $row ? (int)$row->total : 0;
    }

    public static function contarActivos()
    {
        $sql = "SELECT COUNT(*) AS total FROM presentacionproducto WHERE EstadoPresentacionProducto = 1";
        $row = DB::q($sql)->fetch(PDO::FETCH_OBJ);
        return $row ? (int)$row->total : 0;
    }

    public static function contarInactivos()
    {
        $sql = "SELECT COUNT(*) AS total FROM presentacionproducto WHERE EstadoPresentacionProducto = 0";
        $row = DB::q($sql)->fetch(PDO::FETCH_OBJ);
        return $row ? (int)$row->total : 0;
    }

    public static function guardar($nombre, $descripcion, $cantidadBase)
    {
        $sql = "CALL sp_presentacionproducto_guardar(?, ?, ?)";
        $stmt = DB::q($sql, [$nombre, $descripcion, $cantidadBase]);
        $stmt->closeCursor();
        return true;
    }

    public static function obtenerPorId($id)
    {
        $sql = "CALL sp_presentacionproducto_obtener(?)";
        $stmt = DB::q($sql, [$id]);
        $data = $stmt->fetch(PDO::FETCH_OBJ);
        $stmt->closeCursor();
        return $data;
    }

    public static function actualizar($id, $nombre, $descripcion, $cantidadBase)
    {
        $sql = "CALL sp_presentacionproducto_actualizar(?, ?, ?, ?)";
        $stmt = DB::q($sql, [$id, $nombre, $descripcion, $cantidadBase]);
        $stmt->closeCursor();
        return true;
    }

    public static function cambiarEstado($id, $estado)
    {
        $sql = "CALL sp_presentacionproducto_cambiar_estado(?, ?)";
        $stmt = DB::q($sql, [$id, $estado]);
        $stmt->closeCursor();
        return true;
    }

    public static function existeNombre($nombre, $idExcluir = 0)
    {
        $sql = "SELECT COUNT(*) AS total
                FROM presentacionproducto
                WHERE NombrePresentacionProducto = ?
                AND IdPresentacionProducto <> ?";
        $row = DB::q($sql, [$nombre, $idExcluir])->fetch(PDO::FETCH_OBJ);
        return $row ? ((int)$row->total > 0) : false;
    }
}