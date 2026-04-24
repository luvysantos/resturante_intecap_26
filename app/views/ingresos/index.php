<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Gestión de Ingresos</h4>
                <small class="text-muted">Control de ingresos de productos por requisición</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="user-chip">
                <i class="bi bi-person-circle"></i>
                <span>Usuario administrador</span>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <?= $_GET['ok'] == '1' ? 'Ingreso registrado correctamente.' : 'Estado actualizado correctamente.' ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            <?php
                switch ($_GET['error']) {
                    case '1': echo 'Debes ingresar número de requisición y bodega.'; break;
                    case '2': echo 'Debes agregar al menos un producto válido.'; break;
                    case '3': echo 'No fue posible guardar el ingreso.'; break;
                    default: echo 'Ocurrió un error.';
                }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="kpi-row">
        <div class="kpi-card">
            <div class="icon blue"><i class="bi bi-box-seam"></i></div>
            <h6>Total ingresos</h6>
            <h3><?= $total ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon green"><i class="bi bi-check-circle"></i></div>
            <h6>Activos</h6>
            <h3><?= $activos ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon red"><i class="bi bi-x-circle"></i></div>
            <h6>Inactivos</h6>
            <h3><?= $inactivos ?></h3>
        </div>
    </div>

    <div class="module-header">
        <div>
            <h2 class="module-title mb-0">Ingresos</h2>
            <p>Administra documentos de ingreso de productos</p>
        </div>

        <a href="index.php?url=ingreso/nuevo" class="btn btn-primary-custom text-white">
            <i class="bi bi-plus-circle me-2"></i>Nuevo ingreso
        </a>
    </div>

    <div class="card card-custom shadow-soft mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="ingreso/index">

                <div class="col-md-6">
                    <label class="form-label">Buscar</label>
                    <input type="text" name="busqueda" class="form-control"
                           placeholder="No. requisición o bodega"
                           value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="Todos">Todos</option>
                        <option value="Activo" <?= (($_GET['estado'] ?? '') === 'Activo') ? 'selected' : '' ?>>Activos</option>
                        <option value="Inactivo" <?= (($_GET['estado'] ?? '') === 'Inactivo') ? 'selected' : '' ?>>Inactivos</option>
                    </select>
                </div>

                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-search me-1"></i>Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-custom shadow-soft">
        <div class="card-body">
            <div class="table-responsive table-wrap">
                <table class="table table-hover align-middle table-custom mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>No. requisición</th>
                            <th>Bodega</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($ingresos)): ?>
                            <?php foreach ($ingresos as $ingreso): ?>
                                <tr>
                                    <td><?= $ingreso['IdEncabezadoIngresoProducto'] ?></td>
                                    <td><?= htmlspecialchars($ingreso['NoRequisicionEncabezadoIngresoProducto']) ?></td>
                                    <td><?= htmlspecialchars($ingreso['Ubicacion']) ?></td>
                                    <td><?= htmlspecialchars($ingreso['FechaEncabezadoIngresoProducto']) ?></td>
                                    <td>Q <?= number_format((float)$ingreso['CantidadTotalEncabezadoIngresoProducto'], 2) ?></td>
                                    <td>
                                        <?php if ((int)$ingreso['EstadoEncabezadoIngresoProducto'] === 1): ?>
                                            <span class="badge badge-activo">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactivo">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="action-group">
                                            <a href="index.php?url=ingreso/ver&id=<?= $ingreso['IdEncabezadoIngresoProducto'] ?>"
                                               class="btn-action btn-edit-custom" title="Ver detalle">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <form action="index.php?url=ingreso/cambiarEstado" method="POST" style="display:inline;">
                                                <input type="hidden" name="IdEncabezadoIngresoProducto" value="<?= $ingreso['IdEncabezadoIngresoProducto'] ?>">
                                                <button type="submit"
                                                        class="btn-action <?= ((int)$ingreso['EstadoEncabezadoIngresoProducto'] === 1) ? 'btn-disable-custom' : 'btn-enable-custom' ?>">
                                                    <i class="bi <?= ((int)$ingreso['EstadoEncabezadoIngresoProducto'] === 1) ? 'bi-x-circle' : 'bi-check-circle' ?>"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <div>No se encontraron ingresos registrados.</div>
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