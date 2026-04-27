<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Gestión de Traslados</h4>
                <small class="text-muted">Control de movimientos entre bodegas</small>
            </div>
        </div>

        <div class="user-chip">
            <i class="bi bi-person-circle"></i>
            <span>Usuario administrador</span>
        </div>
    </div>

    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3">
            Traslado registrado correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="kpi-row">
        <div class="kpi-card">
            <div class="icon blue"><i class="bi bi-arrow-left-right"></i></div>
            <h6>Total traslados</h6>
            <h3><?= $total ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon green"><i class="bi bi-check-circle"></i></div>
            <h6>Activos</h6>
            <h3><?= $activos ?></h3>
        </div>
    </div>

    <div class="module-header">
        <div>
            <h2 class="module-title mb-0">Traslados</h2>
            <p>Administra los movimientos de productos entre bodegas</p>
        </div>

        <a href="index.php?url=traslados/nuevo" class="btn btn-primary-custom text-white">
            <i class="bi bi-plus-circle me-2"></i>Nuevo traslado
        </a>
    </div>

    <div class="card card-custom shadow-soft">
        <div class="card-body">
            <div class="table-responsive table-wrap">
                <table class="table table-hover align-middle table-custom mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Bodega origen</th>
                            <th>Bodega destino</th>
                            <th>Total productos</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($traslados)): ?>
                            <?php foreach ($traslados as $t): ?>
                                <tr>
                                    <td><?= $t['IdEncabezadoTrasladoProducto'] ?></td>
                                    <td><?= htmlspecialchars($t['FechaEncabezadoTrasladoProducto']) ?></td>
                                    <td><?= htmlspecialchars($t['BodegaOrigen']) ?></td>
                                    <td><?= htmlspecialchars($t['BodegaDestino']) ?></td>
                                    <td><?= htmlspecialchars($t['TotalProductos']) ?></td>
                                    <td>
                                        <?php if ((int)$t['EstadoEncabezadoTrasladoProducto'] === 1): ?>
                                            <span class="badge badge-activo">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactivo">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <div>No se encontraron traslados registrados.</div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>