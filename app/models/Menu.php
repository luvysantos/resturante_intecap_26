<?php

require_once __DIR__ . '/../core/Model.php';

class Menu extends Model
{
    public function getAll(string $search = '', string $estado = '', string $tipo = ''): array
    {
        $stmt = $this->db->prepare("CALL sp_menu_listar(:search, :estado, :tipo)");
        $stmt->execute([
            ':search' => $search,
            ':estado' => $estado,
            ':tipo' => $tipo
        ]);

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getTiposServicio(): array
    {
        $stmt = $this->db->query("
            SELECT IdTipoServicio, NombreTipoServicio
            FROM tiposervicio
            WHERE EstadoTipoServicio = 1
            ORDER BY NombreTipoServicio ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarRecetaAjax(string $busqueda): array
{
    $stmt = $this->db->prepare("CALL sp_receta_buscar_ajax(:busqueda)");
    $stmt->execute([
        ':busqueda' => $busqueda
    ]);

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();

    return $data;
}
    public function getRecetas(): array
    {
        $stmt = $this->db->prepare("CALL sp_receta_select_activa()");
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_menu_crear(
            :NombrePlatoPrincipal,
            :DescripcionPlatoPrincipal,
            :FechaEncabezadoMenuPrincipal,
            :CantidadPorcionesEncabezadoMenuPrincipal,
            :PrecioVentaEncabezadoMenu,
            :IdTipoPlato
        )");

        $ok = $stmt->execute([
            ':NombrePlatoPrincipal' => $data['NombrePlatoPrincipal'],
            ':DescripcionPlatoPrincipal' => $data['DescripcionPlatoPrincipal'],
            ':FechaEncabezadoMenuPrincipal' => $data['FechaEncabezadoMenuPrincipal'],
            ':CantidadPorcionesEncabezadoMenuPrincipal' => $data['CantidadPorcionesEncabezadoMenuPrincipal'],
            ':PrecioVentaEncabezadoMenu' => $data['PrecioVentaEncabezadoMenu'],
            ':IdTipoPlato' => $data['IdTipoPlato']
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function update(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_menu_actualizar(
            :IdMenuPrincipal,
            :NombrePlatoPrincipal,
            :DescripcionPlatoPrincipal,
            :FechaEncabezadoMenuPrincipal,
            :CantidadPorcionesEncabezadoMenuPrincipal,
            :PrecioVentaEncabezadoMenu,
            :IdTipoPlato
        )");

        $ok = $stmt->execute([
            ':IdMenuPrincipal' => $data['IdMenuPrincipal'],
            ':NombrePlatoPrincipal' => $data['NombrePlatoPrincipal'],
            ':DescripcionPlatoPrincipal' => $data['DescripcionPlatoPrincipal'],
            ':FechaEncabezadoMenuPrincipal' => $data['FechaEncabezadoMenuPrincipal'],
            ':CantidadPorcionesEncabezadoMenuPrincipal' => $data['CantidadPorcionesEncabezadoMenuPrincipal'],
            ':PrecioVentaEncabezadoMenu' => $data['PrecioVentaEncabezadoMenu'],
            ':IdTipoPlato' => $data['IdTipoPlato']
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function cambiarEstado(int $id): bool
    {
        $stmt = $this->db->prepare("CALL sp_menu_cambiar_estado(:IdMenuPrincipal)");
        $ok = $stmt->execute([
            ':IdMenuPrincipal' => $id
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function getDetalle(int $idMenu): array
    {
        $stmt = $this->db->prepare("CALL sp_menu_detalle_listar(:IdMenuPrincipal)");
        $stmt->execute([
            ':IdMenuPrincipal' => $idMenu
        ]);

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function agregarDetalle(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_menu_detalle_agregar(
            :IdMenuPrincipal,
            :IdReceta,
            :CantidadDetalleMenuPrincipal
        )");

        $ok = $stmt->execute([
            ':IdMenuPrincipal' => $data['IdMenuPrincipal'],
            ':IdReceta' => $data['IdReceta'],
            ':CantidadDetalleMenuPrincipal' => $data['CantidadDetalleMenuPrincipal']
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function quitarDetalle(int $idDetalle): bool
    {
        $stmt = $this->db->prepare("CALL sp_menu_detalle_quitar(:IdDetalleMenuPrinicpal)");

        $ok = $stmt->execute([
            ':IdDetalleMenuPrinicpal' => $idDetalle
        ]);

        $stmt->closeCursor();
        return $ok;
    }
}