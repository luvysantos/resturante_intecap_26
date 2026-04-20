<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Reportes</h4>
                <small class="text-muted">Consultas consolidadas de inventario</small>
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
            <h2 class="module-title mb-0">Reporte de existencias por producto</h2>
            <p>Consulta el total disponible de un producto en todas las bodegas activas</p>
        </div>
    </div>

    <div class="card card-custom shadow-soft mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-3 align-items-end">
                <input type="hidden" name="url" value="reporte">

                <div class="col-md-8 position-relative">
                    <label class="form-label">Producto</label>

                    <?php
                        $nombreProductoSeleccionado = '';
                        if (!empty($_GET['producto_resumen'])) {
                            foreach ($productos as $producto) {
                                if ((int)$producto['IdProducto'] === (int)$_GET['producto_resumen']) {
                                    $nombreProductoSeleccionado = $producto['NombreProducto'];
                                    break;
                                }
                            }
                        }
                    ?>

                    <input
                        type="text"
                        id="productoBusqueda"
                        class="form-control"
                        placeholder="Escriba las primeras letras del producto..."
                        value="<?= htmlspecialchars($nombreProductoSeleccionado) ?>"
                        autocomplete="off"
                        required
                    >

                    <input
                        type="hidden"
                        name="producto_resumen"
                        id="productoResumenId"
                        value="<?= htmlspecialchars($_GET['producto_resumen'] ?? '') ?>"
                    >

                    <div id="autocompleteProductos" class="autocomplete-box d-none">
                        <?php foreach ($productos as $producto): ?>
                            <div
                                class="autocomplete-item"
                                data-id="<?= htmlspecialchars($producto['IdProducto']) ?>"
                                data-nombre="<?= htmlspecialchars($producto['NombreProducto']) ?>"
                            >
                                <strong><?= htmlspecialchars($producto['NombreProducto']) ?></strong>
                                <?php if (!empty($producto['DescripcionProducto'])): ?>
                                    <small><?= htmlspecialchars($producto['DescripcionProducto']) ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-md-4 d-grid">
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-bar-chart-line me-1"></i>Ver resumen
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (!empty($resumenProducto)): ?>
        <div class="kpi-row mb-4">
            <div class="kpi-card">
                <div class="icon blue"><i class="bi bi-box-seam"></i></div>
                <h6>Producto seleccionado</h6>
                <h3 style="font-size: 24px;"><?= htmlspecialchars($resumenProducto['NombreProducto']) ?></h3>
            </div>

            <div class="kpi-card">
                <div class="icon green"><i class="bi bi-stack"></i></div>
                <h6>Total en existencia</h6>
                <h3><?= htmlspecialchars($resumenProducto['TotalExistencia']) ?></h3>
            </div>

            <div class="kpi-card">
                <div class="icon orange"><i class="bi bi-building"></i></div>
                <h6>Bodegas con stock</h6>
                <h3><?= htmlspecialchars($resumenProducto['TotalBodegas']) ?></h3>
            </div>

            <div class="kpi-card">
                <div class="icon red"><i class="bi bi-clipboard-data"></i></div>
                <h6>Tipo de reporte</h6>
                <h3 style="font-size: 22px;">Existencias</h3>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($desgloseBodegas) && !empty($resumenProducto)): ?>
        <div class="card card-custom shadow-soft mb-4">
            <div class="card-body">
                <div class="module-header mb-3">
                    <div>
                        <h3 class="mb-1" style="font-weight: 800;">Desglose por bodega</h3>
                        <p class="mb-0 text-muted">Cantidad disponible del producto en cada bodega activa</p>
                    </div>
                </div>

                <div class="row g-3">
                    <?php
                        $totalGeneral = (float)($resumenProducto['TotalExistencia'] ?? 0);
                    ?>

                    <?php foreach ($desgloseBodegas as $item): ?>
                        <?php
                            $cantidad = (float)$item['TotalExistenciaBodega'];
                            $porcentaje = ($totalGeneral > 0) ? ($cantidad / $totalGeneral) * 100 : 0;
                        ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="kpi-card h-100">
                                <div class="icon blue">
                                    <i class="bi bi-building"></i>
                                </div>

                                <h6><?= htmlspecialchars($item['Ubicacion']) ?></h6>

                                <div class="product-desc mb-2">
                                    <?= htmlspecialchars($item['DescripcionBodega']) ?>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold">Cantidad</span>
                                    <span class="fw-bold"><?= htmlspecialchars($item['TotalExistenciaBodega']) ?></span>
                                </div>

                                <div class="reporte-barra-wrap mb-2">
                                    <div class="reporte-barra-fill" style="width: <?= number_format($porcentaje, 2, '.', '') ?>%;"></div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Participación</small>
                                    <small class="fw-bold"><?= number_format($porcentaje, 1) ?>%</small>
                                </div>

                                <?php if ($cantidad <= 0): ?>
                                    <div class="alert alert-warning py-2 px-3 mt-3 mb-0 small">
                                        Sin existencias en esta bodega
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>