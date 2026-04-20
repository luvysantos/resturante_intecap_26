<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Gestión de Bodegas</h4>
                <small class="text-muted">Administración de bodegas para control de inventario y traslados</small>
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
                    case '1': echo 'Bodega registrada correctamente.'; break;
                    case '2': echo 'Bodega actualizada correctamente.'; break;
                    case '3': echo 'Estado de la bodega actualizado correctamente.'; break;
                    default: echo 'Operación realizada correctamente.'; break;
                }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="kpi-row">
        <div class="kpi-card">
            <div class="icon blue"><i class="bi bi-building"></i></div>
            <h6>Total bodegas</h6>
            <h3><?= count($bodegas) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon green"><i class="bi bi-check-circle"></i></div>
            <h6>Activas</h6>
            <h3><?= count(array_filter($bodegas, fn($b) => (int)$b['EstadoBodega'] === 1)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon red"><i class="bi bi-x-circle"></i></div>
            <h6>Inactivas</h6>
            <h3><?= count(array_filter($bodegas, fn($b) => (int)$b['EstadoBodega'] === 0)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon orange"><i class="bi bi-diagram-3"></i></div>
            <h6>Tipos de bodega</h6>
            <h3><?= count($tiposBodega) ?></h3>
        </div>
    </div>

    <div class="module-header">
        <div>
            <h2 class="module-title mb-0">Bodegas</h2>
            <p>Configura las bodegas que usarás para existencias y traslados de productos</p>
        </div>

        <button class="btn btn-primary-custom text-white"
                data-bs-toggle="modal"
                data-bs-target="#modalNuevaBodega">
            <i class="bi bi-plus-circle me-2"></i>Nueva bodega
        </button>
    </div>

    <div class="card card-custom shadow-soft mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="bodega">

                <div class="col-md-5">
                    <label class="form-label">Buscar</label>
                    <input type="text"
                           name="busqueda"
                           class="form-control"
                           placeholder="Ubicación, descripción o tipo"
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
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select">
                        <option value="">Todos</option>
                        <?php foreach ($tiposBodega as $tipo): ?>
                            <option value="<?= htmlspecialchars($tipo['IdTipoBodega']) ?>"
                                <?= (isset($_GET['tipo']) && $_GET['tipo'] == $tipo['IdTipoBodega']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tipo['NombreTipoBodega']) ?>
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
                    <a href="index.php?url=bodega" class="btn btn-outline-secondary">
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
                            <th>Ubicación</th>
                            <th>Descripción</th>
                            <th>Tipo de bodega</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($bodegas)): ?>
                            <?php foreach ($bodegas as $bodega): ?>
                                <tr>
                                    <td><?= htmlspecialchars($bodega['IdBodega']) ?></td>
                                    <td><div class="product-name"><?= htmlspecialchars($bodega['Ubicacion']) ?></div></td>
                                    <td><div class="product-desc"><?= htmlspecialchars($bodega['DescripcionBodega']) ?></div></td>
                                    <td><?= htmlspecialchars($bodega['NombreTipoBodega'] ?? '') ?></td>
                                    <td>
                                        <?php if ((int)$bodega['EstadoBodega'] === 1): ?>
                                            <span class="badge badge-activo">Activa</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactivo">Inactiva</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="action-group">
                                            <button
                                                type="button"
                                                class="btn-action btn-edit-custom btn-editar-bodega"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarBodega"
                                                data-id="<?= htmlspecialchars($bodega['IdBodega']) ?>"
                                                data-ubicacion="<?= htmlspecialchars($bodega['Ubicacion']) ?>"
                                                data-descripcion="<?= htmlspecialchars($bodega['DescripcionBodega']) ?>"
                                                data-tipo="<?= htmlspecialchars($bodega['IdTipoBodega']) ?>"
                                                title="Editar bodega"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action <?= ((int)$bodega['EstadoBodega'] === 1) ? 'btn-disable-custom' : 'btn-enable-custom' ?> btn-cambiar-estado-bodega"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEstadoBodega"
                                                data-id="<?= htmlspecialchars($bodega['IdBodega']) ?>"
                                                data-ubicacion="<?= htmlspecialchars($bodega['Ubicacion']) ?>"
                                                title="<?= ((int)$bodega['EstadoBodega'] === 1) ? 'Desactivar bodega' : 'Activar bodega' ?>"
                                            >
                                                <i class="bi <?= ((int)$bodega['EstadoBodega'] === 1) ? 'bi-x-circle' : 'bi-check-circle' ?>"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <div>No se encontraron bodegas registradas.</div>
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
<div class="modal fade" id="modalNuevaBodega" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=bodega/guardar" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-building-add me-2"></i>Nueva bodega
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Ubicación</label>
                            <input type="text" name="Ubicacion" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de bodega</label>
                            <select name="IdTipoBodega" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($tiposBodega as $tipo): ?>
                                    <option value="<?= htmlspecialchars($tipo['IdTipoBodega']) ?>">
                                        <?= htmlspecialchars($tipo['NombreTipoBodega']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <input type="text" name="DescripcionBodega" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Guardar bodega
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar -->
<div class="modal fade" id="modalEditarBodega" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=bodega/actualizar" method="POST">
                <input type="hidden" name="IdBodega" id="edit_IdBodega">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>Editar bodega
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Ubicación</label>
                            <input type="text" name="Ubicacion" id="edit_Ubicacion" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de bodega</label>
                            <select name="IdTipoBodega" id="edit_IdTipoBodega" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($tiposBodega as $tipo): ?>
                                    <option value="<?= htmlspecialchars($tipo['IdTipoBodega']) ?>">
                                        <?= htmlspecialchars($tipo['NombreTipoBodega']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <input type="text" name="DescripcionBodega" id="edit_DescripcionBodega" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Actualizar bodega
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Estado -->
<div class="modal fade" id="modalEstadoBodega" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=bodega/cambiarEstado" method="POST">
                <input type="hidden" name="IdBodega" id="estado_IdBodega">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-circle me-2"></i>Cambiar estado
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-0">
                        ¿Deseas cambiar el estado de la bodega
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