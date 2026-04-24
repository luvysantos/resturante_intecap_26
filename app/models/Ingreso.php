<?php

require_once __DIR__ . '/../core/Model.php';

class Ingreso extends Model
{
    public function getAll(string $search = '', string $estado = 'Todos'): array
    {
        $stmt = $this->db->prepare("CALL sp_ingreso_listar(:search, :estado)");
        $stmt->execute([
            ':search' => $search,
            ':estado' => $estado
        ]);

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getBodegas(): array
    {
        $stmt = $this->db->query("CALL sp_ingreso_bodegas_activas()");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getProductos(): array
    {
        $stmt = $this->db->query("CALL sp_ingreso_productos_activos()");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getDetalleByEncabezado(int $idEncabezado): array
    {
        $stmt = $this->db->prepare("CALL sp_ingreso_detalle_por_encabezado(:id)");
        $stmt->execute([':id' => $idEncabezado]);

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function guardarIngreso(array $encabezado, array $detalle): bool
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO encabezadoingresoproducto
                (
                    FechaEncabezadoIngresoProducto,
                    CantidadTotalEncabezadoIngresoProducto,
                    NoRequisicionEncabezadoIngresoProducto,
                    EstadoEncabezadoIngresoProducto,
                    IdBodega
                )
                VALUES (?, ?, ?, 1, ?)
            ");

            $stmt->execute([
                $encabezado['fecha'],
                $encabezado['total'],
                $encabezado['numero'],
                $encabezado['bodega']
            ]);

            $idEncabezado = (int)$this->db->lastInsertId();

            foreach ($detalle as $item) {
                $stmtDetalle = $this->db->prepare("
                    INSERT INTO detalleencabezadoingresoproducto
                    (
                        CantidadDetalleEncabezadoIngresoProducto,
                        PrecioUnitarioDetalleEncabezadoIngresoProducto,
                        FechaCaducidadDetalleEncabezadoIngresoProducto,
                        EstadoDetalleEncabezadoIngresoProducto,
                        IdEncabezadoIngresoProducto,
                        IdProducto
                    )
                    VALUES (?, ?, ?, 1, ?, ?)
                ");

                $stmtDetalle->execute([
                    $item['cantidad'],
                    $item['precio'],
                    $item['fechaCaducidad'],
                    $idEncabezado,
                    $item['producto']
                ]);

                $stmtExistencia = $this->db->prepare("CALL sp_existencia_sumar_o_crear(?, ?, ?)");
                $stmtExistencia->execute([
                    $item['producto'],
                    $encabezado['bodega'],
                    $item['cantidad']
                ]);
                $stmtExistencia->closeCursor();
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
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM encabezadoingresoproducto");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0);
    }

    public function contarActivos(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM encabezadoingresoproducto WHERE EstadoEncabezadoIngresoProducto = 1");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0);
    }

    public function contarInactivos(): int
    {
        $stmt = $this->db->query("SELECT COUNT(*) AS total FROM encabezadoingresoproducto WHERE EstadoEncabezadoIngresoProducto = 0");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0);
    }

    public function cambiarEstado(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE encabezadoingresoproducto
            SET EstadoEncabezadoIngresoProducto = IF(EstadoEncabezadoIngresoProducto = 1, 0, 1)
            WHERE IdEncabezadoIngresoProducto = ?
        ");

        return $stmt->execute([$id]);
    }
}