<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<div class="main-content">
    <div class="container-fluid py-4">
        <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>

                <div>
                    <h4 class="mb-1 fw-bold">Gestión de Presentaciones</h4>
                    <small class="text-muted">Administra las presentaciones de producto del sistema</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="user-chip">
                    <i class="bi bi-person-circle"></i>
                    <span>Usuario administrador</span>
                </div>
            </div>
        </div>
        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="row g-4 mb-4">
            <div class="kpi-row">
    <div class="kpi-card">
        <div class="icon blue"><i class="bi bi-box-seam"></i></div>
        <h6>Total presentaciones</h6>
        <h3><?= (int)$total ?></h3>
    </div>

    <div class="kpi-card">
        <div class="icon green"><i class="bi bi-check-circle"></i></div>
        <h6>Activas</h6>
        <h3><?= (int)$activos ?></h3>
    </div>

    <div class="kpi-card">
        <div class="icon red"><i class="bi bi-x-circle"></i></div>
        <h6>Inactivas</h6>
        <h3><?= (int)$inactivos ?></h3>
    </div>
</div>
        </div>
        <div class="module-header">
            <div>
                <h2 class="module-title mb-0">Presentaciones</h2>
                <p>Administra las presentaciones de producto del sistema</p>
            </div>

            <button class="btn btn-primary-custom text-white"
                data-bs-toggle="modal"
                data-bs-target="#modalNuevaPresentacion">
                <i class="bi bi-plus-circle me-2"></i>Nueva presentación
            </button>
        </div>
        <div class="pp-filter-card mb-4">
            <form method="GET" action="index.php">
                <input type="hidden" name="url" value="presentacionproducto/index">

                <div class="row g-3 align-items-end">
                    <div class="col-lg-6">
                        <label class="form-label fw-semibold">Buscar</label>
                        <input
                            type="text"
                            name="busqueda"
                            class="form-control pp-input"
                            placeholder="Buscar por nombre, descripción o cantidad base"
                            value="<?= htmlspecialchars($busqueda) ?>">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Estado</label>
                        <select name="estado" class="form-select pp-input">
                            <option value="Todos" <?= $estado === 'Todos' ? 'selected' : '' ?>>Todos</option>
                            <option value="Activo" <?= $estado === 'Activo' ? 'selected' : '' ?>>Activo</option>
                            <option value="Inactivo" <?= $estado === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>

                    <div class="col-lg-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn pp-btn-primary flex-fill">
                                <i class="bi bi-search me-2"></i>Filtrar
                            </button>
                            <a href="index.php?url=presentacionproducto/index" class="btn btn-outline-secondary rounded-4 px-4">
                                Limpiar
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="pp-table-card">
            <div class="table-responsive">
                <table class="table align-middle mb-0 pp-table">
                    <thead>
                        <tr>
                            <th style="width: 90px;">ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th style="width: 160px;">Cant. unidad base</th>
                            <th style="width: 120px;">Estado</th>
                            <th style="width: 180px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($presentaciones)): ?>
                            <?php foreach ($presentaciones as $p): ?>
                                <tr>
                                    <td><?= (int)$p->IdPresentacionProducto ?></td>
                                    <td class="fw-semibold text-dark"><?= htmlspecialchars($p->NombrePresentacionProducto) ?></td>
                                    <td><?= htmlspecialchars($p->DescripcionPresentacionProducto ?? '') ?></td>
                                    <td><?= number_format((float)$p->CantidadUnidadBase, 2) ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?= (int)$p->EstadoPresentacionProducto === 1 ? 'bg-success' : 'bg-danger' ?>">
                                            <?= (int)$p->EstadoPresentacionProducto === 1 ? 'Activo' : 'Inactivo' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning rounded-3 btn-editar-presentacion"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarPresentacion"
                                                data-id="<?= (int)$p->IdPresentacionProducto ?>"
                                                data-nombre="<?= htmlspecialchars($p->NombrePresentacionProducto, ENT_QUOTES) ?>"
                                                data-descripcion="<?= htmlspecialchars($p->DescripcionPresentacionProducto ?? '', ENT_QUOTES) ?>"
                                                data-cantidad="<?= (float)$p->CantidadUnidadBase ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <?php if ((int)$p->EstadoPresentacionProducto === 1): ?>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-danger rounded-3 btn-cambiar-estado-presentacion"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEstadoPresentacion"
                                                    data-id="<?= (int)$p->IdPresentacionProducto ?>"
                                                    data-estado="0"
                                                    data-nombre="<?= htmlspecialchars($p->NombrePresentacionProducto, ENT_QUOTES) ?>"
                                                    data-accion="Inactivar">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            <?php else: ?>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-success rounded-3 btn-cambiar-estado-presentacion"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEstadoPresentacion"
                                                    data-id="<?= (int)$p->IdPresentacionProducto ?>"
                                                    data-estado="1"
                                                    data-nombre="<?= htmlspecialchars($p->NombrePresentacionProducto, ENT_QUOTES) ?>"
                                                    data-accion="Activar">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    No se encontraron presentaciones.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nuevo -->
<div class="modal fade" id="modalNuevaPresentacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="index.php?url=presentacionproducto/guardar">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Nueva presentación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nombre</label>
                            <input type="text" name="nombre" class="form-control pp-input" maxlength="100" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Cantidad unidad base</label>
                            <input type="number" step="0.01" min="0.01" name="cantidad_base" class="form-control pp-input" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="descripcion" class="form-control pp-input" rows="3" maxlength="150"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn pp-btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar -->
<div class="modal fade" id="modalEditarPresentacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="index.php?url=presentacionproducto/actualizar">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Editar presentación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_presentacion_id">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nombre</label>
                            <input type="text" name="nombre" id="edit_presentacion_nombre" class="form-control pp-input" maxlength="100" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Cantidad unidad base</label>
                            <input type="number" step="0.01" min="0.01" name="cantidad_base" id="edit_presentacion_cantidad" class="form-control pp-input" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Descripción</label>
                            <textarea name="descripcion" id="edit_presentacion_descripcion" class="form-control pp-input" rows="3" maxlength="150"></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn pp-btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Estado -->
<div class="modal fade" id="modalEstadoPresentacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="index.php?url=presentacionproducto/cambiarEstado">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="presentacion_estado_modal_titulo">Cambiar estado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="presentacion_estado_id">
                    <input type="hidden" name="estado" id="presentacion_estado_valor">

                    <p class="mb-0">
                        ¿Deseas <strong id="presentacion_estado_accion_texto"></strong> la presentación
                        <strong id="presentacion_estado_nombre_texto"></strong>?
                    </p>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn" id="presentacion_estado_btn_confirmar">Confirmar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.btn-editar-presentacion').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_presentacion_id').value = this.dataset.id;
                document.getElementById('edit_presentacion_nombre').value = this.dataset.nombre;
                document.getElementById('edit_presentacion_descripcion').value = this.dataset.descripcion;
                document.getElementById('edit_presentacion_cantidad').value = this.dataset.cantidad;
            });
        });

        document.querySelectorAll('.btn-cambiar-estado-presentacion').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const estado = this.dataset.estado;
                const nombre = this.dataset.nombre;
                const accion = this.dataset.accion;

                document.getElementById('presentacion_estado_id').value = id;
                document.getElementById('presentacion_estado_valor').value = estado;
                document.getElementById('presentacion_estado_nombre_texto').textContent = nombre;
                document.getElementById('presentacion_estado_accion_texto').textContent = accion.toLowerCase();
                document.getElementById('presentacion_estado_modal_titulo').textContent = accion + ' presentación';

                const btnConfirmar = document.getElementById('presentacion_estado_btn_confirmar');
                btnConfirmar.textContent = accion;
                btnConfirmar.className = estado === '1' ?
                    'btn btn-success rounded-4' :
                    'btn btn-danger rounded-4';
            });
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>