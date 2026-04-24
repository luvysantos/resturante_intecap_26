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
                    <h4 class="mb-1 fw-bold">Gestión de Tipos de Producto</h4>
                    <small class="text-muted">Administra los tipos de producto utilizados en el sistema</small>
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
                    <h6>Total tipos</h6>
                    <h3><?= (int)$total ?></h3>
                </div>

                <div class="kpi-card">
                    <div class="icon green"><i class="bi bi-check-circle"></i></div>
                    <h6>Activos</h6>
                    <h3><?= (int)$activos ?></h3>
                </div>

                <div class="kpi-card">
                    <div class="icon red"><i class="bi bi-x-circle"></i></div>
                    <h6>Inactivos</h6>
                    <h3><?= (int)$inactivos ?></h3>
                </div>
            </div>
        </div>
        <div class="module-header">
            <div>
                <h2 class="module-title mb-0">Tipos de producto</h2>
                <p>Administra los tipos de producto utilizados en el sistema</p>
            </div>

            <button class="btn btn-primary-custom text-white"
                data-bs-toggle="modal"
                data-bs-target="#modalNuevoTipo">
                <i class="bi bi-plus-circle me-2"></i>Nuevo tipo
            </button>
        </div>
        <div class="tp-filter-card mb-4">
            <form method="GET" action="index.php">
                <input type="hidden" name="url" value="tipoproducto/index">

                <div class="row g-3 align-items-end">
                    <div class="col-lg-6">
                        <label class="form-label fw-semibold">Buscar</label>
                        <input
                            type="text"
                            name="busqueda"
                            class="form-control tp-input"
                            placeholder="Buscar por nombre del tipo de producto"
                            value="<?= htmlspecialchars($busqueda) ?>">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Estado</label>
                        <select name="estado" class="form-select tp-input">
                            <option value="Todos" <?= $estado === 'Todos' ? 'selected' : '' ?>>Todos</option>
                            <option value="Activo" <?= $estado === 'Activo' ? 'selected' : '' ?>>Activo</option>
                            <option value="Inactivo" <?= $estado === 'Inactivo' ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>

                    <div class="col-lg-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn tp-btn-primary flex-fill">
                                <i class="bi bi-search me-2"></i>Filtrar
                            </button>
                            <a href="index.php?url=tipoproducto/index" class="btn btn-outline-secondary rounded-4 px-4">
                                Limpiar
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="tp-table-card">
            <div class="table-responsive">
                <table class="table align-middle mb-0 tp-table">
                    <thead>
                        <tr>
                            <th style="width: 90px;">ID</th>
                            <th>Nombre tipo producto</th>
                            <th style="width: 150px;">Estado</th>
                            <th style="width: 180px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($tipos)): ?>
                            <?php foreach ($tipos as $t): ?>
                                <tr>
                                    <td><?= (int)$t->IdTipoProducto ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark">
                                            <?= htmlspecialchars($t->NombreTipoProducto) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill <?= (int)$t->EstadoTipoProducto === 1 ? 'bg-success' : 'bg-danger' ?>">
                                            <?= (int)$t->EstadoTipoProducto === 1 ? 'Activo' : 'Inactivo' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <button
                                                type="button"
                                                class="btn btn-sm btn-warning rounded-3 btn-editar-tipo"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarTipo"
                                                data-id="<?= (int)$t->IdTipoProducto ?>"
                                                data-nombre="<?= htmlspecialchars($t->NombreTipoProducto, ENT_QUOTES) ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <?php if ((int)$t->EstadoTipoProducto === 1): ?>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-danger rounded-3 btn-cambiar-estado"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEstadoTipo"
                                                    data-id="<?= (int)$t->IdTipoProducto ?>"
                                                    data-estado="0"
                                                    data-nombre="<?= htmlspecialchars($t->NombreTipoProducto, ENT_QUOTES) ?>"
                                                    data-accion="Inactivar">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            <?php else: ?>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-success rounded-3 btn-cambiar-estado"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalEstadoTipo"
                                                    data-id="<?= (int)$t->IdTipoProducto ?>"
                                                    data-estado="1"
                                                    data-nombre="<?= htmlspecialchars($t->NombreTipoProducto, ENT_QUOTES) ?>"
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
                                <td colspan="4" class="text-center py-5 text-muted">
                                    No se encontraron tipos de producto.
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
<div class="modal fade" id="modalNuevoTipo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="index.php?url=tipoproducto/guardar">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Nuevo tipo de producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input
                            type="text"
                            name="nombre"
                            class="form-control tp-input"
                            maxlength="50"
                            required
                            placeholder="Ejemplo: Lácteos">
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn tp-btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar -->
<div class="modal fade" id="modalEditarTipo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="index.php?url=tipoproducto/actualizar">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Editar tipo de producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre</label>
                        <input
                            type="text"
                            name="nombre"
                            id="edit_nombre"
                            class="form-control tp-input"
                            maxlength="50"
                            required>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn tp-btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Estado -->
<div class="modal fade" id="modalEstadoTipo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="index.php?url=tipoproducto/cambiarEstado">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="estado_modal_titulo">Cambiar estado</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="estado_id">
                    <input type="hidden" name="estado" id="estado_valor">

                    <p class="mb-0">
                        ¿Deseas <strong id="estado_accion_texto"></strong> el tipo de producto
                        <strong id="estado_nombre_texto"></strong>?
                    </p>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn" id="estado_btn_confirmar">Confirmar</button>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        const botonesEditar = document.querySelectorAll('.btn-editar-tipo');
        botonesEditar.forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('edit_id').value = this.dataset.id;
                document.getElementById('edit_nombre').value = this.dataset.nombre;
            });
        });

        const botonesEstado = document.querySelectorAll('.btn-cambiar-estado');
        botonesEstado.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const estado = this.dataset.estado;
                const nombre = this.dataset.nombre;
                const accion = this.dataset.accion;

                document.getElementById('estado_id').value = id;
                document.getElementById('estado_valor').value = estado;
                document.getElementById('estado_nombre_texto').textContent = nombre;
                document.getElementById('estado_accion_texto').textContent = accion.toLowerCase();
                document.getElementById('estado_modal_titulo').textContent = accion + ' tipo de producto';

                const btnConfirmar = document.getElementById('estado_btn_confirmar');
                btnConfirmar.textContent = accion;

                if (estado === '1') {
                    btnConfirmar.className = 'btn btn-success rounded-4';
                } else {
                    btnConfirmar.className = 'btn btn-danger rounded-4';
                }
            });
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>