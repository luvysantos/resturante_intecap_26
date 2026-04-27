<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Gestión de Menús</h4>
                <small class="text-muted">Administra los menús del restaurante escuela</small>
            </div>
        </div>

        <div class="user-chip">
            <i class="bi bi-person-circle"></i>
            <span>Usuario administrador</span>
        </div>
    </div>

    <?php if (isset($_GET['ok'])): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <?php
            switch ($_GET['ok']) {
                case '1':
                    echo 'Menú registrado correctamente.';
                    break;
                case '2':
                    echo 'Menú actualizado correctamente.';
                    break;
                case '3':
                    echo 'Estado del menú actualizado correctamente.';
                    break;
                case '4':
                    echo 'Receta agregada al menú correctamente.';
                    break;
                case '5':
                    echo 'Receta quitada del menú correctamente.';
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
            <div class="icon blue"><i class="bi bi-card-checklist"></i></div>
            <h6>Total menús</h6>
            <h3><?= count($menus) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon green"><i class="bi bi-check-circle"></i></div>
            <h6>Activos</h6>
            <h3><?= count(array_filter($menus, fn($m) => (int)$m['EstadoMenu'] === 1)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon red"><i class="bi bi-x-circle"></i></div>
            <h6>Inactivos</h6>
            <h3><?= count(array_filter($menus, fn($m) => (int)$m['EstadoMenu'] === 0)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon orange"><i class="bi bi-cash-stack"></i></div>
            <h6>Costo acumulado</h6>
            <h3>Q<?= number_format(array_sum(array_column($menus, 'CostoTotalMenu')), 2) ?></h3>
        </div>
    </div>

    <div class="module-header mt-4">
        <div>
            <h2 class="module-title mb-1">Menús</h2>
            <p class="text-muted mb-0">Crea menús a partir de recetas registradas</p>
        </div>

        <button class="btn btn-primary-custom text-white px-4 py-2 shadow-soft"
                data-bs-toggle="modal"
                data-bs-target="#modalNuevoMenu">
            <i class="bi bi-plus-circle me-2"></i>Nuevo menú
        </button>
    </div>

    <div class="card card-custom shadow-soft mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="menu">

                <div class="col-md-5">
                    <label class="form-label">Buscar</label>
                    <input type="text"
                           name="busqueda"
                           class="form-control"
                           placeholder="Buscar por nombre del menú"
                           value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" <?= ($_GET['estado'] ?? '') === '1' ? 'selected' : '' ?>>Activos</option>
                        <option value="0" <?= ($_GET['estado'] ?? '') === '0' ? 'selected' : '' ?>>Inactivos</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom text-white w-100">
                        <i class="bi bi-search me-1"></i>Filtrar
                    </button>
                    <a href="index.php?url=menu" class="btn btn-outline-secondary w-100">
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
                            <th>Menú</th>
                            <th>Tipo servicio</th>
                            <th>Porciones</th>
                            <th>Costo total</th>
                            <th>Costo por porción</th>
                            <th>Precio venta</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($menus)): ?>
                            <?php foreach ($menus as $menu): ?>
                                <tr>
                                    <td><?= htmlspecialchars($menu['IdMenu']) ?></td>

                                    <td>
                                        <div class="product-name">
                                            <?= htmlspecialchars($menu['NombreMenu']) ?>
                                        </div>
                                    </td>

                                    <td><?= htmlspecialchars($menu['NombreTipoServicio'] ?? 'Sin asignar') ?></td>

                                    <td><?= htmlspecialchars($menu['CantidadPorcionesMenu']) ?></td>

                                    <td>
                                        <span class="code-chip">
                                            Q<?= number_format((float)$menu['CostoTotalMenu'], 2) ?>
                                        </span>
                                    </td>

                                    <td>
                                        Q<?= number_format((float)$menu['CostoPorPorcionMenu'], 2) ?>
                                    </td>

                                    <td>
                                        Q<?= number_format((float)$menu['PrecioVentaMenu'], 2) ?>
                                    </td>

                                    <td>
                                        <?php if ((int)$menu['EstadoMenu'] === 1): ?>
                                            <span class="badge badge-activo">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactivo">Inactivo</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <div class="action-group">
                                            <button
                                                type="button"
                                                class="btn-action btn-edit-custom btn-editar-menu"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarMenu"
                                                data-id="<?= htmlspecialchars($menu['IdMenu']) ?>"
                                                data-nombre="<?= htmlspecialchars($menu['NombreMenu']) ?>"
                                                data-tipo="<?= htmlspecialchars($menu['IdTipoServicio']) ?>"
                                                data-porciones="<?= htmlspecialchars($menu['CantidadPorcionesMenu']) ?>"
                                                data-precio="<?= htmlspecialchars($menu['PrecioVentaMenu']) ?>"
                                                title="Editar menú"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action btn-enable-custom btn-ver-detalle-menu"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDetalleMenu"
                                                data-id="<?= htmlspecialchars($menu['IdMenu']) ?>"
                                                data-nombre="<?= htmlspecialchars($menu['NombreMenu']) ?>"
                                                title="Ver detalle"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action <?= ((int)$menu['EstadoMenu'] === 1) ? 'btn-disable-custom' : 'btn-enable-custom' ?> btn-cambiar-estado-menu"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEstadoMenu"
                                                data-id="<?= htmlspecialchars($menu['IdMenu']) ?>"
                                                data-nombre="<?= htmlspecialchars($menu['NombreMenu']) ?>"
                                                data-label="<?= ((int)$menu['EstadoMenu'] === 1) ? 'desactivar' : 'activar' ?>"
                                            >
                                                <i class="bi <?= ((int)$menu['EstadoMenu'] === 1) ? 'bi-x-circle' : 'bi-check-circle' ?>"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <div>No se encontraron menús registrados.</div>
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

<!-- MODAL NUEVO MENÚ -->
<div class="modal fade" id="modalNuevoMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=menu/guardar" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-card-checklist me-2"></i>Nuevo menú
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nombre del menú</label>
                            <input type="text" name="NombreMenu" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de servicio</label>
                            <select name="IdTipoServicio" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($tiposServicio as $tipo): ?>
                                    <option value="<?= htmlspecialchars($tipo['IdTipoServicio']) ?>">
                                        <?= htmlspecialchars($tipo['NombreTipoServicio']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Cantidad de porciones</label>
                            <input type="number" name="CantidadPorcionesMenu" class="form-control" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Precio de venta</label>
                            <input type="number" step="0.01" name="PrecioVentaMenu" class="form-control" required>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Guardar menú
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- MODAL EDITAR MENÚ -->
<div class="modal fade" id="modalEditarMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=menu/actualizar" method="POST">

                <input type="hidden" name="IdMenu" id="edit_IdMenu">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>Editar menú
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nombre del menú</label>
                            <input type="text" name="NombreMenu" id="edit_NombreMenu" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de servicio</label>
                            <select name="IdTipoServicio" id="edit_IdTipoServicio" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($tiposServicio as $tipo): ?>
                                    <option value="<?= htmlspecialchars($tipo['IdTipoServicio']) ?>">
                                        <?= htmlspecialchars($tipo['NombreTipoServicio']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Cantidad de porciones</label>
                            <input type="number" name="CantidadPorcionesMenu" id="edit_CantidadPorcionesMenu" class="form-control" min="1" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Precio de venta</label>
                            <input type="number" step="0.01" name="PrecioVentaMenu" id="edit_PrecioVentaMenu" class="form-control" required>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Actualizar menú
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- MODAL ESTADO -->
<div class="modal fade" id="modalEstadoMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=menu/cambiarEstado" method="POST">
                <input type="hidden" name="IdMenu" id="estado_IdMenu">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-circle me-2"></i>Cambiar estado
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-0">
                        ¿Deseas <strong id="estado_accion_menu"></strong> el menú
                        <strong id="estado_nombre_menu"></strong>?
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

<!-- MODAL DETALLE MENÚ -->
<div class="modal fade" id="modalDetalleMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-card-list me-2"></i>
                    Detalle del menú: <span id="detalle_nombre_menu"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form action="index.php?url=menu/agregarDetalle" method="POST" class="row g-3 align-items-end mb-4">
                    <input type="hidden" name="IdMenuPrincipal" id="detalle_IdMenuPrincipal">

                    <div class="col-md-7 position-relative">
        <label class="form-label">Buscar receta</label>

        <input 
            type="text"
            id="buscarRecetaMenu"
            class="form-control"
            placeholder="Escriba el nombre de la receta"
            autocomplete="off">

        <input type="hidden" name="IdReceta" id="IdRecetaSeleccionada">

        <div id="resultadosRecetasMenu"
             class="list-group position-absolute w-100 shadow-sm d-none"
             style="z-index: 3000;"></div>

        <small class="text-muted">
            Seleccione una receta de la lista.
        </small>
    </div>

                    <div class="col-md-3">
                        <label class="form-label">Cantidad</label>
                        <input 
                            type="number" 
                            step="0.01" 
                            min="0.01"
                            name="CantidadDetalleMenuPrincipal" 
                            class="form-control" 
                            value="1" 
                            required>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary-custom text-white w-100">
                            <i class="bi bi-plus-circle me-1"></i>Agregar
                        </button>
                    </div>
                </form>

                <div class="table-responsive table-wrap">
                    <table class="table table-hover align-middle table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Receta</th>
                                <th>Cantidad</th>
                                <th>Costo receta</th>
                                <th>Subtotal</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tablaDetalleMenu">
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Seleccione un menú para ver el detalle.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Al agregar o quitar recetas, el costo total del menú se recalcula automáticamente.
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>