<?php

require_once __DIR__ . '/../core/Model.php';

class Traslado extends Model
{
    public function getAll(): array
    {
        $stmt = $this->db->query("CALL sp_traslado_listar()");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return $data;
    }

    public function getBodegas(): array
    {
        $stmt = $this->db->query("
            SELECT IdBodega, Ubicacion
            FROM bodega
            WHERE EstadoBodega = 1
            ORDER BY Ubicacion
        ");

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return $data;
    }

    public function productosPorBodega(int $idBodega): array
    {
        $stmt = $this->db->prepare("CALL sp_traslado_productos_por_bodega(?)");
        $stmt->execute([$idBodega]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return $data;
    }

    public function unidadesPorProducto(int $idProducto): array
    {
        $stmt = $this->db->prepare("CALL sp_traslado_unidades_por_producto(?)");
        $stmt->execute([$idProducto]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();
        return $data;
    }

    public function guardarTraslado(array $encabezado, array $detalle): bool
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO encabezadotrasladoproducto
                (
                    FechaEncabezadoTrasladoProducto,
                    EstadoEncabezadoTrasladoProducto,
                    IdBodegaOrigen,
                    IdBodegaDestino
                )
                VALUES (NOW(), 1, ?, ?)
            ");

            $stmt->execute([
                $encabezado['bodega_origen'],
                $encabezado['bodega_destino']
            ]);

            $idEncabezado = (int)$this->db->lastInsertId();

            foreach ($detalle as $item) {
                $stmtDetalle = $this->db->prepare("CALL sp_traslado_guardar_detalle(?, ?, ?, ?, ?, ?)");

                $stmtDetalle->execute([
                    $idEncabezado,
                    $encabezado['bodega_origen'],
                    $encabezado['bodega_destino'],
                    $item['producto'],
                    $item['cantidad'],
                    $item['unidad']
                ]);

                $stmtDetalle->closeCursor();
            }

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function contarTotal(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM encabezadotrasladoproducto");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0);
    }

    public function contarActivos(): int
    {
        $stmt = $this->db->query("
            SELECT COUNT(*) AS total
            FROM encabezadotrasladoproducto
            WHERE EstadoEncabezadoTrasladoProducto = 1
        ");

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0);
    }
}