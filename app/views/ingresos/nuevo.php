<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Nuevo ingreso</h4>
                <small class="text-muted">Registra una requisición con varios productos</small>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="user-chip">
                <i class="bi bi-person-circle"></i>
                <span>Usuario administrador</span>
            </div>
        </div>
    </div>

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

    <div class="module-header">
        <div>
            <h2 class="module-title mb-0">Registrar ingreso</h2>
            <p>Captura encabezado y detalle del documento</p>
        </div>

        <a href="index.php?url=ingreso/index" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="index.php?url=ingreso/guardar" method="POST">
        <div class="card card-custom shadow-soft mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">No. requisición</label>
                        <input type="text"
                               name="NoRequisicionEncabezadoIngresoProducto"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Fecha</label>
                        <input type="datetime-local"
                               name="FechaEncabezadoIngresoProducto"
                               class="form-control"
                               value="<?= date('Y-m-d\TH:i') ?>"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Bodega destino</label>
                        <select name="IdBodega" class="form-select" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($bodegas as $bodega): ?>
                                <option value="<?= $bodega['IdBodega'] ?>">
                                    <?= htmlspecialchars($bodega['Ubicacion']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-custom shadow-soft mb-4">
            <div class="card-body ingreso-detalle-card-body">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                    <h5 class="mb-0">Detalle de productos</h5>
                    <button type="button" class="btn btn-primary-custom text-white" id="btnAgregarFila">
                        <i class="bi bi-plus-circle me-2"></i>Agregar producto
                    </button>
                </div>

                <div class="table-responsive ingreso-table-wrap">
                    <table class="table table-hover align-middle table-custom mb-0" id="tablaDetalleIngreso">
                        <thead>
                            <tr>
                                <th style="min-width: 560px;">Producto</th>
                                <th style="width: 150px;">Cantidad</th>
                                <th style="width: 170px;">Precio unitario</th>
                                <th style="width: 190px;">Fecha caducidad</th>
                                <th class="text-center" style="width: 100px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="position-relative">
                                    <input type="hidden" name="IdProducto[]" class="producto-id-hidden">

                                    <div class="d-flex gap-2 align-items-start producto-busqueda-wrap">
                                        <div class="flex-grow-1 position-relative">
                                            <input type="text"
                                                   class="form-control producto-busqueda-input"
                                                   placeholder="Buscar por nombre o código de barras"
                                                   autocomplete="off">

                                            <div class="producto-resultados-lista"></div>
                                        </div>

                                        <button type="button"
                                                class="btn btn-outline-primary btn-sm btn-abrir-modal-producto btn-producto-inline">
                                            <i class="bi bi-plus-circle me-1"></i>Nuevo
                                        </button>
                                    </div>
                                </td>

                                <td>
                                    <input type="number"
                                           name="CantidadDetalle[]"
                                           class="form-control"
                                           min="0.01"
                                           step="0.01"
                                           required>
                                </td>

                                <td>
                                    <input type="number"
                                           name="PrecioUnitario[]"
                                           class="form-control"
                                           min="0"
                                           step="0.01"
                                           required>
                                </td>

                                <td>
                                    <input type="date"
                                           name="FechaCaducidad[]"
                                           class="form-control">
                                </td>

                                <td class="text-center">
                                    <button type="button" class="btn-action btn-disable-custom btnEliminarFila">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-2"></i>Guardar ingreso
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- MODAL NUEVO PRODUCTO -->
<div class="modal fade" id="modalNuevoProductoIngreso" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formNuevoProductoAjax">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-box-seam me-2"></i>Nuevo producto
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div id="mensajeProductoAjax" class="mb-3"></div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre del producto</label>
                            <input type="text"
                                   name="NombreProducto"
                                   id="ajax_NombreProducto"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Código de barras</label>
                            <input type="text"
                                   name="CodigoBarrasProducto"
                                   id="ajax_CodigoBarrasProducto"
                                   class="form-control">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Descripción</label>
                            <input type="text"
                                   name="DescripcionProducto"
                                   id="ajax_DescripcionProducto"
                                   class="form-control"
                                   placeholder="Ej: Bolsa 1 lb, Botella 500 ml, Quintal">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipo de producto</label>
                            <select name="IdTipoProducto"
                                    id="ajax_IdTipoProducto"
                                    class="form-select"
                                    required>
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
                            <select name="IdPresentacionProducto"
                                    id="ajax_IdPresentacionProducto"
                                    class="form-select"
                                    required>
                                <option value="">Seleccione</option>
                                <?php foreach ($presentaciones as $presentacion): ?>
                                    <option value="<?= htmlspecialchars($presentacion['IdPresentacionProducto']) ?>">
                                        <?= htmlspecialchars($presentacion['NombrePresentacionProducto']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Cantidad en unidad base</label>
                            <input type="number"
                                   step="0.01"
                                   name="FactorConversionProducto"
                                   id="ajax_FactorConversionProducto"
                                   class="form-control"
                                   placeholder="Ej: 5 (si es bolsa de 5 lb)"
                                   required>
                            <small class="text-muted">
                                Cuánto representa esta presentación en la unidad base
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Unidad base de inventario</label>
                            <select name="IdUnidadControl"
                                    id="ajax_IdUnidadControl"
                                    class="form-select"
                                    required>
                                <option value="">Seleccione una unidad</option>
                                <?php foreach ($unidades as $unidad): ?>
                                    <option value="<?= htmlspecialchars($unidad['IdUnidadMedida']) ?>">
                                        <?= htmlspecialchars($unidad['NombreUnidadMedida']) ?>
                                        (<?= htmlspecialchars($unidad['AbreviaturaUnidadMedida']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">
                                Unidad en la que se controlará el inventario
                            </small>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody = document.querySelector('#tablaDetalleIngreso tbody');
    const btnAgregarFila = document.getElementById('btnAgregarFila');
    const modalProductoEl = document.getElementById('modalNuevoProductoIngreso');
    const modalProducto = new bootstrap.Modal(modalProductoEl);
    const formNuevoProductoAjax = document.getElementById('formNuevoProductoAjax');
    const mensajeProductoAjax = document.getElementById('mensajeProductoAjax');

    let filaActivaProducto = null;

    function plantillaFila() {
        return `
            <tr>
                <td class="position-relative">
                    <input type="hidden" name="IdProducto[]" class="producto-id-hidden">

                    <div class="d-flex gap-2 align-items-start producto-busqueda-wrap">
                        <div class="flex-grow-1 position-relative">
                            <input type="text"
                                   class="form-control producto-busqueda-input"
                                   placeholder="Buscar por nombre o código de barras"
                                   autocomplete="off">

                            <div class="producto-resultados-lista"></div>
                        </div>

                        <button type="button"
                                class="btn btn-outline-primary btn-sm btn-abrir-modal-producto btn-producto-inline">
                            <i class="bi bi-plus-circle me-1"></i>Nuevo
                        </button>
                    </div>
                </td>

                <td>
                    <input type="number"
                           name="CantidadDetalle[]"
                           class="form-control"
                           min="0.01"
                           step="0.01"
                           required>
                </td>

                <td>
                    <input type="number"
                           name="PrecioUnitario[]"
                           class="form-control"
                           min="0"
                           step="0.01"
                           required>
                </td>

                <td>
                    <input type="date"
                           name="FechaCaducidad[]"
                           class="form-control">
                </td>

                <td class="text-center">
                    <button type="button" class="btn-action btn-disable-custom btnEliminarFila">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }

    btnAgregarFila.addEventListener('click', function () {
        tbody.insertAdjacentHTML('beforeend', plantillaFila());
    });

    tbody.addEventListener('click', function (e) {
        const btnEliminar = e.target.closest('.btnEliminarFila');
        if (btnEliminar) {
            if (tbody.querySelectorAll('tr').length > 1) {
                btnEliminar.closest('tr').remove();
            }
            return;
        }

        const btnModal = e.target.closest('.btn-abrir-modal-producto');
        if (btnModal) {
            filaActivaProducto = btnModal.closest('tr');
            mensajeProductoAjax.innerHTML = '';
            formNuevoProductoAjax.reset();
            modalProducto.show();
            return;
        }

        const item = e.target.closest('.autocomplete-item');
        if (item) {
            const fila = item.closest('tr');
            fila.querySelector('.producto-id-hidden').value = item.dataset.id;
            fila.querySelector('.producto-busqueda-input').value = item.dataset.text;
            fila.querySelector('.producto-resultados-lista').innerHTML = '';
        }
    });

    tbody.addEventListener('input', async function (e) {
        const input = e.target.closest('.producto-busqueda-input');
        if (!input) return;

        const fila = input.closest('tr');
        const lista = fila.querySelector('.producto-resultados-lista');
        const hidden = fila.querySelector('.producto-id-hidden');
        const q = input.value.trim();

        hidden.value = '';
        lista.innerHTML = '';

        if (q.length < 2) return;

        try {
            const resp = await fetch(`index.php?url=producto/buscarAjax&q=${encodeURIComponent(q)}`);
            const data = await resp.json();

            if (!Array.isArray(data) || data.length === 0) {
                lista.innerHTML = `<div class="autocomplete-item-empty">Sin resultados</div>`;
                return;
            }

            lista.innerHTML = data.map(item => `
                <div class="autocomplete-item"
                     data-id="${item.IdProducto}"
                     data-text="${item.NombreProducto} | ${item.DescripcionProducto ?? 'Sin descripción'} | Cod: ${item.CodigoBarrasProducto ?? 'Sin código'}">
                    <strong>${item.NombreProducto}</strong><br>
                    <small>${item.DescripcionProducto ?? 'Sin descripción'} | Cod: ${item.CodigoBarrasProducto ?? 'Sin código'}</small>
                </div>
            `).join('');
        } catch (error) {
            lista.innerHTML = `<div class="autocomplete-item-empty">Error al buscar</div>`;
        }
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.producto-busqueda-wrap')) {
            document.querySelectorAll('.producto-resultados-lista').forEach(el => el.innerHTML = '');
        }
    });

    formNuevoProductoAjax.addEventListener('submit', async function (e) {
        e.preventDefault();

        mensajeProductoAjax.innerHTML = '';

        const unidad = document.getElementById('ajax_IdUnidadControl').value;
        const factor = document.getElementById('ajax_FactorConversionProducto').value;

        if (!unidad) {
            mensajeProductoAjax.innerHTML = `<div class="alert alert-danger py-2 mb-0">Debe seleccionar la unidad base de inventario.</div>`;
            return;
        }

        if (!factor || parseFloat(factor) <= 0) {
            mensajeProductoAjax.innerHTML = `<div class="alert alert-danger py-2 mb-0">El factor de conversión debe ser mayor a 0.</div>`;
            return;
        }

        const formData = new FormData(formNuevoProductoAjax);

        try {
            const resp = await fetch('index.php?url=producto/guardarAjax', {
                method: 'POST',
                body: formData
            });

            const data = await resp.json();

            if (!data.ok) {
                mensajeProductoAjax.innerHTML = `
                    <div class="alert alert-danger py-2 mb-0">
                        ${data.message}
                    </div>
                `;
                return;
            }

            if (filaActivaProducto && data.producto) {
                const texto = `${data.producto.NombreProducto} | ${data.producto.DescripcionProducto ?? 'Sin descripción'} | Cod: ${data.producto.CodigoBarrasProducto ?? 'Sin código'}`;
                filaActivaProducto.querySelector('.producto-id-hidden').value = data.producto.IdProducto;
                filaActivaProducto.querySelector('.producto-busqueda-input').value = texto;
                filaActivaProducto.querySelector('.producto-resultados-lista').innerHTML = '';
            }

            mensajeProductoAjax.innerHTML = `
                <div class="alert alert-success py-2 mb-0">
                    ${data.message}
                </div>
            `;

            setTimeout(() => {
                modalProducto.hide();
            }, 600);

        } catch (error) {
            mensajeProductoAjax.innerHTML = `
                <div class="alert alert-danger py-2 mb-0">
                    Ocurrió un error al guardar el producto.
                </div>
            `;
        }
    });

    const tipoProducto = document.getElementById('ajax_IdTipoProducto');
    tipoProducto.addEventListener('change', function () {
        const texto = this.options[this.selectedIndex]?.text?.toLowerCase() || '';
        const selectUnidad = document.getElementById('ajax_IdUnidadControl');

        function seleccionarPorTexto(fragmento) {
            for (let option of selectUnidad.options) {
                if (option.text.toLowerCase().includes(fragmento)) {
                    selectUnidad.value = option.value;
                    break;
                }
            }
        }

        if (texto.includes('grano') || texto.includes('condimento') || texto.includes('carne')) {
            seleccionarPorTexto('(lb)');
        } else if (texto.includes('bebida') || texto.includes('lácteo')) {
            seleccionarPorTexto('(l)');
        } else if (texto.includes('empaque')) {
            seleccionarPorTexto('(und)');
        }
    });
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>