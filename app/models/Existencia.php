<?php

require_once __DIR__ . '/../core/Model.php';

class Existencia extends Model
{
    public function getAll(string $search = '', string $estado = '', string $bodega = ''): array
    {
        $stmt = $this->db->prepare("CALL sp_existencia_listar(:search, :estado, :bodega)");
        $stmt->bindValue(':search', $search);
        $stmt->bindValue(':estado', $estado);
        $stmt->bindValue(':bodega', $bodega);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getBodegas(): array
    {
        $stmt = $this->db->query("CALL sp_existencia_bodegas_activas()");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getProductos(): array
    {
        $stmt = $this->db->query("CALL sp_existencia_productos_activos()");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_existencia_crear(
            :CantidadExistenciaProductos,
            :IdBodega,
            :IdProducto
        )");

        $ok = $stmt->execute([
            ':CantidadExistenciaProductos' => $data['CantidadExistenciaProductos'],
            ':IdBodega' => $data['IdBodega'],
            ':IdProducto' => $data['IdProducto'],
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function update(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_existencia_actualizar(
            :IdExistenciaProductos,
            :CantidadExistenciaProductos,
            :IdBodega,
            :IdProducto
        )");

        $ok = $stmt->execute([
            ':IdExistenciaProductos' => $data['IdExistenciaProductos'],
            ':CantidadExistenciaProductos' => $data['CantidadExistenciaProductos'],
            ':IdBodega' => $data['IdBodega'],
            ':IdProducto' => $data['IdProducto'],
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function cambiarEstado(int $id): bool
    {
        $stmt = $this->db->prepare("CALL sp_existencia_cambiar_estado(:IdExistenciaProductos)");
        $ok = $stmt->execute([
            ':IdExistenciaProductos' => $id
        ]);
        $stmt->closeCursor();

        return $ok;
    }

    public function getResumenProducto(int $idProducto): ?array
{
    $stmt = $this->db->prepare("CALL sp_existencia_resumen_producto(:IdProducto)");
    $stmt->execute([
        ':IdProducto' => $idProducto
    ]);

    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();

    return $data ?: null;
}
}