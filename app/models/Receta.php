<?php

require_once __DIR__ . '/../core/Model.php';

class Receta extends Model
{
    public function getAll(string $search = '', string $estado = '', string $clasificacion = ''): array
    {
        $stmt = $this->db->prepare("CALL sp_receta_listar(:search, :estado, :clasificacion)");
        $stmt->execute([
            ':search' => $search,
            ':estado' => $estado,
            ':clasificacion' => $clasificacion
        ]);

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getClasificaciones(): array
    {
        $stmt = $this->db->prepare("CALL sp_receta_clasificaciones()");
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getOrigenes(): array
    {
        $stmt = $this->db->prepare("CALL sp_receta_origenes()");
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_receta_crear(
            :NombreReceta,
            :TamanioPorcionReceta,
            :NumeroPorcionesReceta,
            :TemperaturaCelciusServicioReceta,
            :TemperaturaFahrenheitReceta,
            :TiempoElaboracionMinutosReceta,
            :CodigoIntecapReceta,
            :ProcedimientoReceta,
            :IdClasificacionReceta,
            :IdOrigenReceta
        )");

        $ok = $stmt->execute([
            ':NombreReceta' => $data['NombreReceta'],
            ':TamanioPorcionReceta' => $data['TamanioPorcionReceta'],
            ':NumeroPorcionesReceta' => $data['NumeroPorcionesReceta'],
            ':TemperaturaCelciusServicioReceta' => $data['TemperaturaCelciusServicioReceta'],
            ':TemperaturaFahrenheitReceta' => $data['TemperaturaFahrenheitReceta'],
            ':TiempoElaboracionMinutosReceta' => $data['TiempoElaboracionMinutosReceta'],
            ':CodigoIntecapReceta' => $data['CodigoIntecapReceta'],
            ':ProcedimientoReceta' => $data['ProcedimientoReceta'],
            ':IdClasificacionReceta' => $data['IdClasificacionReceta'],
            ':IdOrigenReceta' => $data['IdOrigenReceta']
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function update(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_receta_actualizar(
            :IdReceta,
            :NombreReceta,
            :TamanioPorcionReceta,
            :NumeroPorcionesReceta,
            :TemperaturaCelciusServicioReceta,
            :TemperaturaFahrenheitReceta,
            :TiempoElaboracionMinutosReceta,
            :CodigoIntecapReceta,
            :ProcedimientoReceta,
            :IdClasificacionReceta,
            :IdOrigenReceta
        )");

        $ok = $stmt->execute([
            ':IdReceta' => $data['IdReceta'],
            ':NombreReceta' => $data['NombreReceta'],
            ':TamanioPorcionReceta' => $data['TamanioPorcionReceta'],
            ':NumeroPorcionesReceta' => $data['NumeroPorcionesReceta'],
            ':TemperaturaCelciusServicioReceta' => $data['TemperaturaCelciusServicioReceta'],
            ':TemperaturaFahrenheitReceta' => $data['TemperaturaFahrenheitReceta'],
            ':TiempoElaboracionMinutosReceta' => $data['TiempoElaboracionMinutosReceta'],
            ':CodigoIntecapReceta' => $data['CodigoIntecapReceta'],
            ':ProcedimientoReceta' => $data['ProcedimientoReceta'],
            ':IdClasificacionReceta' => $data['IdClasificacionReceta'],
            ':IdOrigenReceta' => $data['IdOrigenReceta']
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function cambiarEstado(int $id): bool
    {
        $stmt = $this->db->prepare("CALL sp_receta_cambiar_estado(:IdReceta)");
        $ok = $stmt->execute([':IdReceta' => $id]);

        $stmt->closeCursor();
        return $ok;
    }

   public function buscarProductoAjax(string $busqueda): array
{
    $stmt = $this->db->prepare("
        SELECT
            p.IdProducto,
            p.NombreProducto,
            p.DescripcionProducto,
            p.CodigoBarrasProducto,
            pp.NombrePresentacionProducto,
            COALESCE(p.FactorConversionProducto, 1) AS FactorConversionProducto,

            COALESCE((
                SELECT 
                    CASE 
                        WHEN dei.CantidadDetalleEncabezadoIngresoProducto > 0
                        THEN dei.PrecioUnitarioDetalleEncabezadoIngresoProducto 
                             / dei.CantidadDetalleEncabezadoIngresoProducto
                        ELSE 0
                    END
                FROM detalleencabezadoingresoproducto dei
                WHERE dei.IdProducto = p.IdProducto
                  AND dei.EstadoDetalleEncabezadoIngresoProducto = 1
                ORDER BY dei.IdDetalleEncabezadoIngresoProducto DESC
                LIMIT 1
            ), 0) AS CostoUnitarioProducto

        FROM producto p
        LEFT JOIN presentacionproducto pp
            ON pp.IdPresentacionProducto = p.IdPresentacionProducto

        WHERE p.EstadoProducto = 1
          AND (
                p.NombreProducto LIKE :busqueda
                OR p.DescripcionProducto LIKE :busqueda
                OR p.CodigoBarrasProducto LIKE :busqueda
          )

        ORDER BY p.NombreProducto ASC
        LIMIT 15
    ");

    $stmt->execute([
        ':busqueda' => '%' . $busqueda . '%'
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function getDetalle(int $idReceta): array
    {
        $stmt = $this->db->prepare("CALL sp_receta_detalle_listar(:IdReceta)");
        $stmt->execute([':IdReceta' => $idReceta]);

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function agregarDetalle(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_receta_detalle_agregar(
            :IdReceta,
            :IdProducto,
            :CantidadUtilizadaDetalleReceta,
            :UnidadMedidaUtilizadaDetalleReceta,
            :EspecificacionesTDetalleReceta,
            :CantidadMerma
        )");

        $ok = $stmt->execute([
            ':IdReceta' => $data['IdReceta'],
            ':IdProducto' => $data['IdProducto'],
            ':CantidadUtilizadaDetalleReceta' => $data['CantidadUtilizadaDetalleReceta'],
            ':UnidadMedidaUtilizadaDetalleReceta' => $data['UnidadMedidaUtilizadaDetalleReceta'],
            ':EspecificacionesTDetalleReceta' => $data['EspecificacionesTDetalleReceta'],
            ':CantidadMerma' => $data['CantidadMerma']
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function quitarDetalle(int $idDetalleReceta): bool
    {
        $stmt = $this->db->prepare("CALL sp_receta_detalle_quitar(:IdDetalleReceta)");
        $ok = $stmt->execute([':IdDetalleReceta' => $idDetalleReceta]);

        $stmt->closeCursor();
        return $ok;
    }
}