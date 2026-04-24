<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Detalle del ingreso</h4>
                <small class="text-muted">Visualización del documento registrado</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="user-chip">
                <i class="bi bi-person-circle"></i>
                <span>Usuario administrador</span>
            </div>
        </div>
    </div>

    <div class="module-header">
        <div>
            <h2 class="module-title mb-0">Ingreso #<?= $encabezado['IdEncabezadoIngresoProducto'] ?></h2>
            <p>Requisición: <?= htmlspecialchars($encabezado['NoRequisicionEncabezadoIngresoProducto']) ?></p>
        </div>

        <a href="index.php?url=ingreso/index" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <div class="card card-custom shadow-soft mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><strong>Bodega:</strong> <?= htmlspecialchars($encabezado['Ubicacion']) ?></div>
                <div class="col-md-3"><strong>Fecha:</strong> <?= htmlspecialchars($encabezado['FechaEncabezadoIngresoProducto']) ?></div>
                <div class="col-md-3"><strong>Total:</strong> Q <?= number_format((float)$encabezado['CantidadTotalEncabezadoIngresoProducto'], 2) ?></div>
                <div class="col-md-3">
                    <strong>Estado:</strong>
                    <?= ((int)$encabezado['EstadoEncabezadoIngresoProducto'] === 1) ? 'Activo' : 'Inactivo' ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom shadow-soft">
        <div class="card-body">
            <div class="table-responsive table-wrap">
                <table class="table table-hover align-middle table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio unitario</th>
                            <th>Caducidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalle as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['NombreProducto']) ?></td>
                                <td><?= number_format((float)$item['CantidadDetalleEncabezadoIngresoProducto'], 2) ?></td>
                                <td>Q <?= number_format((float)$item['PrecioUnitarioDetalleEncabezadoIngresoProducto'], 2) ?></td>
                                <td><?= htmlspecialchars($item['FechaCaducidadDetalleEncabezadoIngresoProducto'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>