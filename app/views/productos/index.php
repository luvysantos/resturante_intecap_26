<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>


<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Gestión de Productos</h4>
                <small class="text-muted">Catálogo principal de productos del restaurante escuela</small>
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
                case '1':
                    echo 'Producto registrado correctamente.';
                    break;
                case '2':
                    echo 'Producto actualizado correctamente.';
                    break;
                case '3':
                    echo 'Estado del producto actualizado correctamente.';
                    break;
                default:
                    echo 'Operación realizada correctamente.';
                    break;
            }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="kpi-row">
        <div class="kpi-card">
            <div class="icon blue"><i class="bi bi-box-seam"></i></div>
            <h6>Total productos</h6>
            <h3><?= count($productos) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon green"><i class="bi bi-check-circle"></i></div>
            <h6>Activos</h6>
            <h3><?= count(array_filter($productos, fn($p) => (int)$p['EstadoProducto'] === 1)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon red"><i class="bi bi-x-circle"></i></div>
            <h6>Inactivos</h6>
            <h3><?= count(array_filter($productos, fn($p) => (int)$p['EstadoProducto'] === 0)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon orange"><i class="bi bi-tags"></i></div>
            <h6>Tipos disponibles</h6>
            <h3><?= count($tipos) ?></h3>
        </div>
    </div>

    <div class="module-header mt-4">
        <div>
            <h2 class="module-title mb-1">Productos</h2>
            <p class="text-muted mb-0">Administra los productos con una interfaz moderna y ordenada</p>
        </div>
        <button class="btn btn-primary-custom text-white px-4 py-2 shadow-soft"
            data-bs-toggle="modal"
            data-bs-target="#modalNuevoProducto">
            <i class="bi bi-plus-circle me-2"></i>Nuevo producto
        </button>
    </div>

    <div class="card card-custom shadow-soft mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="producto">

                <div class="col-md-5">
                    <label class="form-label">Buscar</label>
                    <input type="text"
                        name="busqueda"
                        class="form-control"
                        placeholder="Nombre, descripción o código de barras"
                        value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" <?= (isset($_GET['estado']) && $_GET['estado'] === '1') ? 'selected' : '' ?>>Activos</option>
                        <option value="0" <?= (isset($_GET['estado']) && $_GET['estado'] === '0') ? 'selected' : '' ?>>Inactivos</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom text-white w-100">
                        <i class="bi bi-search me-1"></i>Filtrar
                    </button>
                    <a href="index.php?url=producto" class="btn btn-outline-secondary w-100">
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
                            <th>Descripción</th>
                            <th>Código de barras</th>
                            <th>Tipo</th>
                            <th>Presentación</th>
                            <th>Factor</th>
                            <th>Unidad control</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($productos)): ?>
                            <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td><?= htmlspecialchars($producto['IdProducto']) ?></td>
                                    <td>
                                        <div class="product-name"><?= htmlspecialchars($producto['NombreProducto']) ?></div>
                                    </td>
                                    <td>
                                        <div class="product-desc"><?= htmlspecialchars($producto['DescripcionProducto']) ?></div>
                                    </td>
                                    <td>
                                        <span class="code-chip"><?= htmlspecialchars($producto['CodigoBarrasProducto']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($producto['NombreTipoProducto'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($producto['NombrePresentacionProducto'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($producto['FactorConversionProducto']) ?></td>
                                    <td><?= htmlspecialchars($producto['IdUnidadControl']) ?></td>
                                    <td>
                                        <?php if ((int)$producto['EstadoProducto'] === 1): ?>
                                            <span class="badge badge-activo">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactivo">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="action-group">
                                            <button
                                                type="button"
                                                class="btn-action btn-edit-custom btn-editar-producto"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarProducto"
                                                data-id="<?= htmlspecialchars($producto['IdProducto']) ?>"
                                                data-nombre="<?= htmlspecialchars($producto['NombreProducto']) ?>"
                                                data-descripcion="<?= htmlspecialchars($producto['DescripcionProducto']) ?>"
                                                data-codigo="<?= htmlspecialchars($producto['CodigoBarrasProducto']) ?>"
                                                data-tipo="<?= htmlspecialchars($producto['IdTipoProducto']) ?>"
                                                data-presentacion="<?= htmlspecialchars($producto['IdPresentacionProducto']) ?>"
                                                data-factor="<?= htmlspecialchars($producto['FactorConversionProducto']) ?>"
                                                data-unidad="<?= htmlspecialchars($producto['IdUnidadControl']) ?>"
                                                title="Editar producto">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action <?= ((int)$producto['EstadoProducto'] === 1) ? 'btn-disable-custom' : 'btn-enable-custom' ?> btn-cambiar-estado"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEstadoProducto"
                                                data-id="<?= htmlspecialchars($producto['IdProducto']) ?>"
                                                data-nombre="<?= htmlspecialchars($producto['NombreProducto']) ?>"
                                                data-estado="<?= ((int)$producto['EstadoProducto'] === 1) ? 0 : 1 ?>"
                                                data-label="<?= ((int)$producto['EstadoProducto'] === 1) ? 'desactivar' : 'activar' ?>"
                                                title="<?= ((int)$producto['EstadoProducto'] === 1) ? 'Desactivar producto' : 'Activar producto' ?>">
                                                <i class="bi <?= ((int)$producto['EstadoProducto'] === 1) ? 'bi-x-circle' : 'bi-check-circle' ?>"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <div>No se encontraron productos registrados.</div>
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

<!-- MODAL NUEVO PRODUCTO -->
<div class="modal fade" id="modalNuevoProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=producto/guardar" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-box-seam me-2"></i>Nuevo producto
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre del producto</label>
                            <input type="text" name="NombreProducto" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Código de barras</label>
                            <input type="text" name="CodigoBarrasProducto" class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <input type="text" name="DescripcionProducto" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de producto</label>
                            <select name="IdTipoProducto" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($tipos as $tipo): ?>
                                    <option value="<?= htmlspecialchars($tipo['IdTipoProducto']) ?>">
                                        <?= htmlspecialchars($tipo['NombreTipoProducto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Presentación</label>
                            <select name="IdPresentacionProducto" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($presentaciones as $presentacion): ?>
                                    <option value="<?= htmlspecialchars($presentacion['IdPresentacionProducto']) ?>">
                                        <?= htmlspecialchars($presentacion['NombrePresentacionProducto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Factor de conversión</label>
                            <input type="number" step="0.01" name="FactorConversionProducto" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Unidad de control</label>
                            <select name="IdUnidadControl" id="IdUnidadControl" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($unidades as $u): ?>
                                    <option
                                        value="<?= $u['IdUnidadMedida'] ?>"
                                        data-tipo="<?= htmlspecialchars($u['TipoUnidaMedida']) ?>"
                                        data-abreviatura="<?= htmlspecialchars($u['AbreviaturaUnidadMedida']) ?>">
                                        <?= htmlspecialchars($u['NombreUnidadMedida']) ?>
                                        (<?= htmlspecialchars($u['AbreviaturaUnidadMedida']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Guardar producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDITAR PRODUCTO -->
<div class="modal fade" id="modalEditarProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=producto/actualizar" method="POST">
                <input type="hidden" name="IdProducto" id="edit_IdProducto">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>Editar producto
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre del producto</label>
                            <input type="text" name="NombreProducto" id="edit_NombreProducto" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Código de barras</label>
                            <input type="text" name="CodigoBarrasProducto" id="edit_CodigoBarrasProducto" class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <input type="text" name="DescripcionProducto" id="edit_DescripcionProducto" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de producto</label>
                            <select name="IdTipoProducto" id="edit_IdTipoProducto" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($tipos as $tipo): ?>
                                    <option value="<?= htmlspecialchars($tipo['IdTipoProducto']) ?>">
                                        <?= htmlspecialchars($tipo['NombreTipoProducto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Presentación</label>
                            <select name="IdPresentacionProducto" id="edit_IdPresentacionProducto" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($presentaciones as $presentacion): ?>
                                    <option value="<?= htmlspecialchars($presentacion['IdPresentacionProducto']) ?>">
                                        <?= htmlspecialchars($presentacion['NombrePresentacionProducto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Factor de conversión</label>
                            <input type="number" step="0.01" name="FactorConversionProducto" id="edit_FactorConversionProducto" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Unidad de control</label>
                            <select name="IdUnidadControl" id="edit_IdUnidadControl" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($unidades as $u): ?>
                                    <option value="<?= $u['IdUnidadMedida'] ?>">
                                        <?= $u['NombreUnidadMedida'] ?> (<?= $u['AbreviaturaUnidadMedida'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Actualizar producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL CAMBIO ESTADO -->
<div class="modal fade" id="modalEstadoProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=producto/cambiarEstado" method="POST">
                <input type="hidden" name="IdProducto" id="estado_IdProducto">
                <input type="hidden" name="EstadoProducto" id="estado_EstadoProducto">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-circle me-2"></i>Cambiar estado
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-0">
                        ¿Deseas <strong id="estado_accion_texto"></strong> el producto
                        <strong id="estado_nombre_producto"></strong>?
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        Confirmar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="../assets/js/productos.js?v=<?= time() ?>"></script>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
