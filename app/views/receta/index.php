<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">

    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Gestión de Recetas</h4>
                <small class="text-muted">Administra recetas, ingredientes y costos del restaurante escuela</small>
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
                    echo 'Receta registrada correctamente.';
                    break;
                case '2':
                    echo 'Receta actualizada correctamente.';
                    break;
                case '3':
                    echo 'Estado de la receta actualizado correctamente.';
                    break;
                case '4':
                    echo 'Ingrediente agregado correctamente.';
                    break;
                case '5':
                    echo 'Ingrediente quitado correctamente.';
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
            <div class="icon blue"><i class="bi bi-journal-text"></i></div>
            <h6>Total recetas</h6>
            <h3><?= count($recetas) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon green"><i class="bi bi-check-circle"></i></div>
            <h6>Activas</h6>
            <h3><?= count(array_filter($recetas, fn($r) => (int)$r['EstadoReceta'] === 1)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon red"><i class="bi bi-x-circle"></i></div>
            <h6>Inactivas</h6>
            <h3><?= count(array_filter($recetas, fn($r) => (int)$r['EstadoReceta'] === 0)) ?></h3>
        </div>

        <div class="kpi-card">
            <div class="icon orange"><i class="bi bi-cash-stack"></i></div>
            <h6>Costo acumulado</h6>
            <h3>Q<?= number_format(array_sum(array_column($recetas, 'CostoTotalReceta')), 2) ?></h3>
        </div>
    </div>

    <div class="module-header mt-4">
        <div>
            <h2 class="module-title mb-1">Recetas</h2>
            <p class="text-muted mb-0">Crea recetas y calcula costos a partir de productos registrados</p>
        </div>

        <button class="btn btn-primary-custom text-white px-4 py-2 shadow-soft"
                data-bs-toggle="modal"
                data-bs-target="#modalNuevaReceta">
            <i class="bi bi-plus-circle me-2"></i>Nueva receta
        </button>
    </div>

    <div class="card card-custom shadow-soft mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="receta">

                <div class="col-md-5">
                    <label class="form-label">Buscar</label>
                    <input type="text"
                           name="busqueda"
                           class="form-control"
                           placeholder="Buscar por nombre, código o clasificación"
                           value="<?= htmlspecialchars($_GET['busqueda'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="1" <?= ($_GET['estado'] ?? '') === '1' ? 'selected' : '' ?>>Activas</option>
                        <option value="0" <?= ($_GET['estado'] ?? '') === '0' ? 'selected' : '' ?>>Inactivas</option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom text-white w-100">
                        <i class="bi bi-search me-1"></i>Filtrar
                    </button>
                    <a href="index.php?url=receta" class="btn btn-outline-secondary w-100">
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
                            <th>Receta</th>
                            <th>Clasificación</th>
                            <th>Origen</th>
                            <th>Porciones</th>
                            <th>Costo total</th>
                            <th>Costo por porción</th>
                            <th>Tiempo</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($recetas)): ?>
                            <?php foreach ($recetas as $receta): ?>
                                <tr>
                                    <td><?= htmlspecialchars($receta['IdReceta']) ?></td>

                                    <td>
                                        <div class="product-name">
                                            <?= htmlspecialchars($receta['NombreReceta']) ?>
                                        </div>
                                        <small class="text-muted">
                                            Código: <?= htmlspecialchars($receta['CodigoIntecapReceta'] ?? 'N/A') ?>
                                        </small>
                                    </td>

                                    <td><?= htmlspecialchars($receta['NombreClasificacionReceta'] ?? 'Sin clasificación') ?></td>

                                    <td><?= htmlspecialchars($receta['NombreOrigenReceta'] ?? 'Sin origen') ?></td>

                                    <td><?= htmlspecialchars($receta['NumeroPorcionesReceta'] ?? 0) ?></td>

                                    <td>
                                        <span class="code-chip">
                                            Q<?= number_format((float)$receta['CostoTotalReceta'], 2) ?>
                                        </span>
                                    </td>

                                    <td>
                                        Q<?= number_format((float)$receta['CostoPorPorcionReceta'], 2) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($receta['TiempoElaboracionMinutosReceta'] ?? 0) ?> min
                                    </td>

                                    <td>
                                        <?php if ((int)$receta['EstadoReceta'] === 1): ?>
                                            <span class="badge badge-activo">Activa</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactivo">Inactiva</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center">
                                        <div class="action-group">
                                            <button
                                                type="button"
                                                class="btn-action btn-edit-custom btn-editar-receta"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditarReceta"
                                                data-id="<?= htmlspecialchars($receta['IdReceta']) ?>"
                                                data-nombre="<?= htmlspecialchars($receta['NombreReceta']) ?>"
                                                data-tamanio="<?= htmlspecialchars($receta['TamanioPorcionReceta']) ?>"
                                                data-porciones="<?= htmlspecialchars($receta['NumeroPorcionesReceta']) ?>"
                                                data-celcius="<?= htmlspecialchars($receta['TemperaturaCelciusServicioReceta']) ?>"
                                                data-fahrenheit="<?= htmlspecialchars($receta['TemperaturaFahrenheitReceta']) ?>"
                                                data-tiempo="<?= htmlspecialchars($receta['TiempoElaboracionMinutosReceta']) ?>"
                                                data-codigo="<?= htmlspecialchars($receta['CodigoIntecapReceta']) ?>"
                                                data-procedimiento="<?= htmlspecialchars($receta['ProcedimientoReceta']) ?>"
                                                data-clasificacion="<?= htmlspecialchars($receta['IdClasificacionReceta']) ?>"
                                                data-origen="<?= htmlspecialchars($receta['IdOrigenReceta']) ?>"
                                                title="Editar receta"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action btn-enable-custom btn-ver-detalle-receta"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDetalleReceta"
                                                data-id="<?= htmlspecialchars($receta['IdReceta']) ?>"
                                                data-nombre="<?= htmlspecialchars($receta['NombreReceta']) ?>"
                                                title="Ver ingredientes"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            <button
                                                type="button"
                                                class="btn-action <?= ((int)$receta['EstadoReceta'] === 1) ? 'btn-disable-custom' : 'btn-enable-custom' ?> btn-cambiar-estado-receta"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEstadoReceta"
                                                data-id="<?= htmlspecialchars($receta['IdReceta']) ?>"
                                                data-nombre="<?= htmlspecialchars($receta['NombreReceta']) ?>"
                                                data-label="<?= ((int)$receta['EstadoReceta'] === 1) ? 'desactivar' : 'activar' ?>"
                                            >
                                                <i class="bi <?= ((int)$receta['EstadoReceta'] === 1) ? 'bi-x-circle' : 'bi-check-circle' ?>"></i>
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
                                        <div>No se encontraron recetas registradas.</div>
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

<!-- MODAL NUEVA RECETA -->
<div class="modal fade" id="modalNuevaReceta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=receta/guardar" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-journal-plus me-2"></i>Nueva receta
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nombre de la receta</label>
                            <input type="text" name="NombreReceta" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tamaño porción</label>
                            <input type="number" step="0.01" name="TamanioPorcionReceta" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Número de porciones</label>
                            <input type="number" name="NumeroPorcionesReceta" class="form-control" min="1" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Temp. °C servicio</label>
                            <input type="number" name="TemperaturaCelciusServicioReceta" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Temp. °F</label>
                            <input type="number" name="TemperaturaFahrenheitReceta" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tiempo elaboración</label>
                            <input type="number" name="TiempoElaboracionMinutosReceta" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Código INTECAP</label>
                            <input type="text" name="CodigoIntecapReceta" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Clasificación</label>
                            <select name="IdClasificacionReceta" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($clasificaciones as $clasificacion): ?>
                                    <option value="<?= htmlspecialchars($clasificacion['IdClasificacionReceta']) ?>">
                                        <?= htmlspecialchars($clasificacion['NombreClasificacionReceta']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Origen</label>
                            <select name="IdOrigenReceta" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($origenes as $origen): ?>
                                    <option value="<?= htmlspecialchars($origen['IdOrigenReceta']) ?>">
                                        <?= htmlspecialchars($origen['NombreOrigenReceta']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Procedimiento</label>
                            <textarea name="ProcedimientoReceta" class="form-control" rows="4"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Guardar receta
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- MODAL EDITAR RECETA -->
<div class="modal fade" id="modalEditarReceta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=receta/actualizar" method="POST">

                <input type="hidden" name="IdReceta" id="edit_IdReceta">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pencil-square me-2"></i>Editar receta
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Nombre de la receta</label>
                            <input type="text" name="NombreReceta" id="edit_NombreReceta" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tamaño porción</label>
                            <input type="number" step="0.01" name="TamanioPorcionReceta" id="edit_TamanioPorcionReceta" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Número de porciones</label>
                            <input type="number" name="NumeroPorcionesReceta" id="edit_NumeroPorcionesReceta" class="form-control" min="1" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Temp. °C servicio</label>
                            <input type="number" name="TemperaturaCelciusServicioReceta" id="edit_TemperaturaCelciusServicioReceta" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Temp. °F</label>
                            <input type="number" name="TemperaturaFahrenheitReceta" id="edit_TemperaturaFahrenheitReceta" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tiempo elaboración</label>
                            <input type="number" name="TiempoElaboracionMinutosReceta" id="edit_TiempoElaboracionMinutosReceta" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Código INTECAP</label>
                            <input type="text" name="CodigoIntecapReceta" id="edit_CodigoIntecapReceta" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Clasificación</label>
                            <select name="IdClasificacionReceta" id="edit_IdClasificacionReceta" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($clasificaciones as $clasificacion): ?>
                                    <option value="<?= htmlspecialchars($clasificacion['IdClasificacionReceta']) ?>">
                                        <?= htmlspecialchars($clasificacion['NombreClasificacionReceta']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Origen</label>
                            <select name="IdOrigenReceta" id="edit_IdOrigenReceta" class="form-select" required>
                                <option value="">Seleccione</option>
                                <?php foreach ($origenes as $origen): ?>
                                    <option value="<?= htmlspecialchars($origen['IdOrigenReceta']) ?>">
                                        <?= htmlspecialchars($origen['NombreOrigenReceta']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Procedimiento</label>
                            <textarea name="ProcedimientoReceta" id="edit_ProcedimientoReceta" class="form-control" rows="4"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-1"></i>Actualizar receta
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- MODAL ESTADO RECETA -->
<div class="modal fade" id="modalEstadoReceta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="index.php?url=receta/cambiarEstado" method="POST">
                <input type="hidden" name="IdReceta" id="estado_IdReceta">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-exclamation-circle me-2"></i>Cambiar estado
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="mb-0">
                        ¿Deseas <strong id="estado_accion_receta"></strong> la receta
                        <strong id="estado_nombre_receta"></strong>?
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

<!-- MODAL DETALLE RECETA -->
<div class="modal fade" id="modalDetalleReceta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-basket me-2"></i>
                    Ingredientes de receta: <span id="detalle_nombre_receta"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form action="index.php?url=receta/agregarDetalle" method="POST" class="row g-3 align-items-end mb-4" id="formDetalleReceta">
                    <input type="hidden" name="IdReceta" id="detalle_IdReceta">
                    <input type="hidden" name="IdProducto" id="detalle_IdProducto">

                    <div class="col-md-5 position-relative">
                        <label class="form-label">Buscar producto / ingrediente</label>
                        <input 
                            type="text"
                            id="buscarProductoReceta"
                            class="form-control"
                            placeholder="Escriba el nombre del producto"
                            autocomplete="off">

                        <div id="resultadosProductosReceta"
                             class="list-group position-absolute w-100 shadow-sm d-none"
                             style="z-index: 3000;"></div>

                        <small class="text-muted">Seleccione un producto de la lista.</small>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Cantidad</label>
                        <input 
                            type="number"
                            step="0.01"
                            min="0.01"
                            name="CantidadUtilizadaDetalleReceta"
                            id="detalle_CantidadUtilizadaDetalleReceta"
                            class="form-control"
                            required>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Unidad usada</label>
                        <input 
                            type="text"
                            name="UnidadMedidaUtilizadaDetalleReceta"
                            class="form-control"
                            placeholder="lb, g, ml, unidad">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Merma</label>
                        <input 
                            type="number"
                            step="0.01"
                            min="0"
                            name="CantidadMerma"
                            class="form-control"
                            value="0">
                    </div>

                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary-custom text-white w-100">
                            <i class="bi bi-plus-circle"></i>
                        </button>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Especificaciones</label>
                        <input 
                            type="text"
                            name="EspecificacionesTDetalleReceta"
                            class="form-control"
                            placeholder="Ej. picado fino, cocido, sin cáscara">
                    </div>
                </form>

                <div id="previewCostoIngrediente" class="alert alert-light border d-none">
                    <strong>Producto seleccionado:</strong> <span id="preview_nombre_producto"></span> |
                    <strong>Costo unitario:</strong> Q<span id="preview_costo_unitario">0.00</span> |
                    <strong>Subtotal estimado:</strong> Q<span id="preview_subtotal_producto">0.00</span>
                </div>

                <div class="table-responsive table-wrap">
                    <table class="table table-hover align-middle table-custom mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Presentación</th>
                                <th>Cantidad</th>
                                <th>Unidad</th>
                                <th>Costo unitario</th>
                                <th>Merma</th>
                                <th>Subtotal</th>
                                <th class="text-center">Acción</th>
                            </tr>
                        </thead>
                        <tbody id="tablaDetalleReceta">
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Seleccione una receta para ver sus ingredientes.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Al agregar o quitar ingredientes, el costo total de la receta se recalcula automáticamente.
                </div>

            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>