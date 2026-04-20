<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Gestión de Existencias</h4>
                <small class="text-muted">Control de cantidades por bodega y producto</small>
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
            <?php
                switch ($_GET['ok']) {
                    case '1': echo 'Existencia registrada correctamente.'; break;
                    case '2': echo 'Existencia actualizada correctamente.'; break;
                    case '3': echo 'Estado de la existencia actualizado correctamente.'; break;
                    default: echo 'Operación realizada correctamente.'; break;
                }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="kpi-row">
        <div class="kpi-card">
            <div class="icon blue"><i class="bi bi-box-seam"></i></div>
            <h6>Total registros</h6>
            <h3><?= count($existencias) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon green"><i class="bi bi-check-circle"></i></div>
            <h6>Activos</h6>
            <h3><?= count(array_filter($existencias, fn($e) => (int)$e['EstadoExistenciaProducto'] === 1)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon red"><i class="bi bi-x-circle"></i></div>
            <h6>Inactivos</h6>
            <h3><?= count(array_filter($existencias, fn($e) => (int)$e['EstadoExistenciaProducto'] === 0)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon orange"><i class="bi bi-building"></i></div>
            <h6>Bodegas activas</h6>
            <h3><?= count($bodegas) ?></h3>
        </div>
    </div>
    <div class="card card-custom shadow-soft mb-4">
    
</div>

    <div class="module-header">
        <div>
            <h2 class="module-title mb-0">Existencias</h2>
            <p>Administra el stock disponible por producto y bodega</p>
        </div>

        <button class="btn btn-primary-custom text-white"
                data-bs-toggle="modal"
                data-bs-target="#modalNuevaExistencia">
            <i class="bi bi-plus-circle me-2"></i>Nueva existencia
        </button>
    </div>

    <div class="card card-custom shadow-soft mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="existencia">

                <div class="col-md-5">
                    <label class="form-label">Buscar</label>
                    <input type="text"
                           name="busqueda"
                           class="form-control"
                           placeholder="Producto o bodega"
                           value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" <?= (isset($_GET['estado']) && $_GET['estado'] === '1') ? 'selected' : '' ?>>Activas</option>
                        <option value="0" <?= (isset($_GET['estado']) && $_GET['estado'] === '0') ? 'selected' : '' ?>>Inactivas</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Bodega</label>
                    <select name="bodega" class="form-select">
                        <option value="">Todas</option>
                        <?php foreach ($bodegas as $bodega): ?>
                            <option value="<?= htmlspecialchars($bodega['IdBodega']) ?>"
                                <?= (isset($_GET['bodega']) && $_GET['bodega'] == $bodega['IdBodega']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($bodega['Ubicacion']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-search me-1"></i>Filtrar
                    </button>
                </div>

                <div class="col-md-2 d-grid">
                    <a href="index.php?url=existencia" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>Limpiar
                    </a>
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
                            <th>Producto</th>
                            <th>Bodega</th>
                            <th>Cantidad</th>
                            <th>Actualización</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($existencias)): ?>
                            <?php foreach ($existencias as $existencia): ?>
                                <tr>
                                    <td><?= htmlspecialchars($existencia['IdExistenciaProductos']) ?></td>
                                    <td>
                                        <div class="product-name"><?= htmlspecialchars($existencia['NombreProducto']) ?></div>
                                        <div class="product-desc"><?= htmlspecialchars($existencia['DescripcionProducto']) ?></div>
                                    </td>
                                    <td>
                                        <div class="product-name"><?= htmlspecialchars($existencia['Ubicacion']) ?></div>
                                        <div class="product-desc"><?= htmlspecialchars($existencia['DescripcionBodega']) ?></div>
                                    </td>
                                    <td>
                                        <span class="code-chip"><?= htmlspecialchars($existencia['CantidadExistenciaProductos']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($existencia['fechaActualizacionExistenciaProducto']) ?></td>
                                    <td>
                                        <?php if ((int)$existencia['EstadoExistenciaProducto'] === 1): ?>
                                            <span class="badge badge-activo">Activa</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactivo">Inactiva</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="action-group">
                                            <button
                                                type="button"
                                                class="btn-action btn-edit-custom btn-editar-existencia"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarExistencia"
                                                data-id="<?= htmlspecialchars($existencia['IdExistenciaProductos']) ?>"
                                                data-cantidad="<?= htmlspecialchars($existencia['CantidadExistenciaProductos']) ?>"
                                                data-bodega="<?= htmlspecialchars($existencia['IdBodega']) ?>"
                                                data-producto="<?= htmlspecialchars($existencia['IdProducto']) ?>"
                                                title="Editar existencia"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action <?= ((int)$existencia['EstadoExistenciaProducto'] === 1) ? 'btn-disable-custom' : 'btn-enable-custom' ?> btn-cambiar-estado-existencia"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEstadoExistencia"
                                                data-id="<?= htmlspecialchars($existencia['IdExistenciaProductos']) ?>"
                                                data-producto="<?= htmlspecialchars($existencia['NombreProducto']) ?>"
                                                data-bodega="<?= htmlspecialchars($existencia['Ubicacion']) ?>"
                                                title="Cambiar estado"
                                            >
                                                <i class="bi <?= ((int)$existencia['EstadoExistenciaProducto'] === 1) ? 'bi-x-circle' : 'bi-check-circle' ?>"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <div>No se encontraron existencias registradas.</div>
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

<!-- Modal Nueva -->
<div class="modal fade" id="modalNuevaExistencia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=existencia/guardar" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-box-seam me-2"></i>Nueva existencia
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Producto</label>
                            <select name="IdProducto" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($productos as $producto): ?>
                                    <option value="<?= htmlspecialchars($producto['IdProducto']) ?>">
                                        <?= htmlspecialchars($producto['NombreProducto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Bodega</label>
                            <select name="IdBodega" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($bodegas as $bodega): ?>
                                    <option value="<?= htmlspecialchars($bodega['IdBodega']) ?>">
                                        <?= htmlspecialchars($bodega['Ubicacion']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Cantidad</label>
                            <input type="number" step="0.01" min="0" name="CantidadExistenciaProductos" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Guardar existencia
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar -->
<div class="modal fade" id="modalEditarExistencia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=existencia/actualizar" method="POST">
                <input type="hidden" name="IdExistenciaProductos" id="edit_IdExistenciaProductos">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>Editar existencia
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Producto</label>
                            <select name="IdProducto" id="edit_IdProducto" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($productos as $producto): ?>
                                    <option value="<?= htmlspecialchars($producto['IdProducto']) ?>">
                                        <?= htmlspecialchars($producto['NombreProducto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Bodega</label>
                            <select name="IdBodega" id="edit_IdBodega" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($bodegas as $bodega): ?>
                                    <option value="<?= htmlspecialchars($bodega['IdBodega']) ?>">
                                        <?= htmlspecialchars($bodega['Ubicacion']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Cantidad</label>
                            <input type="number" step="0.01" min="0" name="CantidadExistenciaProductos" id="edit_CantidadExistenciaProductos" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Actualizar existencia
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Estado -->
<div class="modal fade" id="modalEstadoExistencia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=existencia/cambiarEstado" method="POST">
                <input type="hidden" name="IdExistenciaProductos" id="estado_IdExistenciaProductos">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-circle me-2"></i>Cambiar estado
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-0">
                        ¿Deseas cambiar el estado de la existencia del producto
                        <strong id="estado_nombre_producto"></strong>
                        en la bodega
                        <strong id="estado_nombre_bodega"></strong>?
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">Confirmar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>