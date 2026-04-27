<?php

require_once __DIR__ . '/../core/Model.php';

class Producto extends Model
{
    public function getAll(string $search = '', string $estado = '', string $tipo = ''): array
    {
        $stmt = $this->db->prepare("CALL sp_producto_listar(:search, :estado, :tipo)");
        $stmt->bindValue(':search', $search);
        $stmt->bindValue(':estado', $estado);
        $stmt->bindValue(':tipo', $tipo);
        $stmt->execute();

        $data = $stmt->fetchAll();
        $stmt->closeCursor();

        return $data;
    }

    public function getTiposProducto(): array
    {
        $stmt = $this->db->query("
            SELECT IdTipoProducto, NombreTipoProducto
            FROM tipoproducto
            WHERE EstadoTipoProducto = 1
            ORDER BY NombreTipoProducto ASC
        ");
        return $stmt->fetchAll();
    }

    public function getPresentaciones(): array
    {
        $stmt = $this->db->query("
            SELECT IdPresentacionProducto, NombrePresentacionProducto
            FROM presentacionproducto
            WHERE EstadoPresentacionProducto = 1
            ORDER BY NombrePresentacionProducto ASC
        ");
        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_producto_crear(
            :NombreProducto,
            :DescripcionProducto,
            :CodigoBarrasProducto,
            :IdTipoProducto,
            :IdPresentacionProducto,
            :FactorConversionProducto,
            :IdUnidadControl
        )");

        $ok = $stmt->execute([
            ':NombreProducto' => $data['NombreProducto'],
            ':DescripcionProducto' => $data['DescripcionProducto'],
            ':CodigoBarrasProducto' => $data['CodigoBarrasProducto'],
            ':IdTipoProducto' => $data['IdTipoProducto'],
            ':IdPresentacionProducto' => $data['IdPresentacionProducto'],
            ':FactorConversionProducto' => $data['FactorConversionProducto'] !== '' ? $data['FactorConversionProducto'] : null,
            ':IdUnidadControl' => $data['IdUnidadControl'] !== '' ? $data['IdUnidadControl'] : null,
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function update(array $data): bool
    {
        $stmt = $this->db->prepare("CALL sp_producto_actualizar(
            :IdProducto,
            :NombreProducto,
            :DescripcionProducto,
            :CodigoBarrasProducto,
            :IdTipoProducto,
            :IdPresentacionProducto,
            :FactorConversionProducto,
            :IdUnidadControl
        )");

        $ok = $stmt->execute([
            ':IdProducto' => $data['IdProducto'],
            ':NombreProducto' => $data['NombreProducto'],
            ':DescripcionProducto' => $data['DescripcionProducto'],
            ':CodigoBarrasProducto' => $data['CodigoBarrasProducto'],
            ':IdTipoProducto' => $data['IdTipoProducto'],
            ':IdPresentacionProducto' => $data['IdPresentacionProducto'],
            ':FactorConversionProducto' => $data['FactorConversionProducto'] !== '' ? $data['FactorConversionProducto'] : null,
            ':IdUnidadControl' => $data['IdUnidadControl'] !== '' ? $data['IdUnidadControl'] : null,
        ]);

        $stmt->closeCursor();
        return $ok;
    }

    public function cambiarEstado(int $id): bool
    {
        $stmt = $this->db->prepare("CALL sp_producto_cambiar_estado(:IdProducto)");
        $ok = $stmt->execute([':IdProducto' => $id]);
        $stmt->closeCursor();
        return $ok;
    }


    public function buscarAjax(string $busqueda): array
{
    $stmt = $this->db->prepare("CALL sp_producto_buscar_ajax(:busqueda)");
    $stmt->execute([
        ':busqueda' => $busqueda
    ]);

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();

    return $data;
}

public function createAndReturnId(array $data): int
{
    $stmt = $this->db->prepare("
        INSERT INTO producto
        (
            NombreProducto,
            DescripcionProducto,
            CodigoBarrasProducto,
            EstadoProducto,
            IdTipoProducto,
            IdPresentacionProducto,
            FactorConversionProducto,
            IdUnidadControl
        )
        VALUES
        (
            :NombreProducto,
            :DescripcionProducto,
            :CodigoBarrasProducto,
            1,
            :IdTipoProducto,
            :IdPresentacionProducto,
            :FactorConversionProducto,
            :IdUnidadControl
        )
    ");

    $stmt->execute([
        ':NombreProducto' => $data['NombreProducto'],
        ':DescripcionProducto' => $data['DescripcionProducto'],
        ':CodigoBarrasProducto' => $data['CodigoBarrasProducto'],
        ':IdTipoProducto' => $data['IdTipoProducto'],
        ':IdPresentacionProducto' => $data['IdPresentacionProducto'],
        ':FactorConversionProducto' => $data['FactorConversionProducto'],
        ':IdUnidadControl' => $data['IdUnidadControl'],
    ]);

    return (int)$this->db->lastInsertId();
}

public function getById(int $id): ?array
{
    $stmt = $this->db->prepare("
        SELECT
            p.IdProducto,
            p.NombreProducto,
            p.CodigoBarrasProducto,
            p.DescripcionProducto,
            p.IdTipoProducto,
            p.IdPresentacionProducto,
            p.FactorConversionProducto,
            p.IdUnidadControl,
            pr.NombrePresentacionProducto
        FROM producto p
        LEFT JOIN presentacionproducto pr
            ON pr.IdPresentacionProducto = p.IdPresentacionProducto
        WHERE p.IdProducto = :id
        LIMIT 1
    ");

    $stmt->execute([':id' => $id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    return $data ?: null;
}

public function getUnidadesMedida(): array
{
    $stmt = $this->db->query("
        SELECT 
            IdUnidadMedida,
            NombreUnidadMedida,
            AbreviaturaUnidadMedida,
            TipoUnidaMedida
        FROM unidadmedida
        WHERE EstadoUnidadMedidad = 1
        ORDER BY NombreUnidadMedida
    ");

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $stmt->closeCursor();

    return $data;
}
}