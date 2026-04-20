<?php

require_once __DIR__ . '/../core/Model.php';

class Bodega extends Model
{
    public function getAll(string $search = '', string $estado = '', string $tipo = ''): array
    {
        $stmt = $this->db->prepare("CALL sp_bodega_listar(:search, :estado, :tipo)");
        $stmt->bindValue(':search', $search);
        $stmt->bindValue(':estado', $estado);
        $stmt->bindValue(':tipo', $tipo);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function getTiposBodega(): array
    {
        $stmt = $this->db->query("CALL sp_tipobodega_listar_activos()");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $data;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_bodega_crear(
            :Ubicacion,
            :DescripcionBodega,
            :IdTipoBodega
        )");

        $ok = $stmt->execute([
            ':Ubicacion' => $data['Ubicacion'],
            ':DescripcionBodega' => $data['DescripcionBodega'],
            ':IdTipoBodega' => $data['IdTipoBodega'],
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function update(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_bodega_actualizar(
            :IdBodega,
            :Ubicacion,
            :DescripcionBodega,
            :IdTipoBodega
        )");

        $ok = $stmt->execute([
            ':IdBodega' => $data['IdBodega'],
            ':Ubicacion' => $data['Ubicacion'],
            ':DescripcionBodega' => $data['DescripcionBodega'],
            ':IdTipoBodega' => $data['IdTipoBodega'],
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function cambiarEstado(int $id): bool
    {
        $stmt = $this->db->prepare("CALL sp_bodega_cambiar_estado(:IdBodega)");
        $ok = $stmt->execute([
            ':IdBodega' => $id
        ]);
        $stmt->closeCursor();

        return $ok;
    }
}