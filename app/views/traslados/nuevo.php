<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>

            <div>
                <h4 class="mb-1 fw-bold">Nuevo traslado</h4>
                <small class="text-muted">Traslada varios productos entre bodegas</small>
            </div>
        </div>

        <div class="user-chip">
            <i class="bi bi-person-circle"></i>
            <span>Usuario administrador</span>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-3">
            <?php
                switch ($_GET['error']) {
                    case '1': echo 'Debes seleccionar bodega origen y destino.'; break;
                    case '2': echo 'La bodega origen y destino no pueden ser la misma.'; break;
                    case '3': echo 'No fue posible guardar el traslado. Verifica stock y unidades.'; break;
                    case '4': echo 'Debes agregar al menos un producto válido.'; break;
                    default: echo 'Ocurrió un error.';
                }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="module-header">
        <div>
            <h2 class="module-title mb-0">Registrar traslado</h2>
            <p>Busca productos, selecciona unidad y cantidad a trasladar</p>
        </div>

        <a href="index.php?url=traslados/index" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver
        </a>
    </div>

    <form action="index.php?url=traslados/guardar" method="POST" id="formTraslado">
        <div class="card card-custom shadow-soft mb-4">
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Bodega origen</label>
                        <select name="IdBodegaOrigen" id="IdBodegaOrigen" class="form-select" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($bodegas as $bodega): ?>
                                <option value="<?= $bodega['IdBodega'] ?>">
                                    <?= htmlspecialchars($bodega['Ubicacion']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bodega destino</label>
                        <select name="IdBodegaDestino" id="IdBodegaDestino" class="form-select" required>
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

                    <button type="button" class="btn btn-primary-custom text-white" id="btnAgregarFilaTraslado">
                        <i class="bi bi-plus-circle me-2"></i>Agregar producto
                    </button>
                </div>

                <div class="alert alert-info">
                    Primero selecciona la bodega origen para cargar los productos disponibles.
                </div>

                <div class="alert alert-warning d-none" id="alertaTraslado"></div>

                <div class="table-responsive ingreso-table-wrap">
                    <table class="table table-hover align-middle table-custom mb-0" id="tablaDetalleTraslado">
                        <thead>
                            <tr>
                                <th style="min-width: 520px;">Producto</th>
                                <th style="width: 160px;">Cantidad</th>
                                <th style="width: 190px;">Unidad</th>
                                <th style="width: 220px;">Conversión / Stock</th>
                                <th class="text-center" style="width: 100px;">Acción</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td class="position-relative">
                                    <input type="hidden" name="IdProducto[]" class="producto-id-hidden">

                                    <div class="producto-busqueda-wrap">
                                        <input type="text"
                                               class="form-control producto-busqueda-input"
                                               placeholder="Buscar producto disponible"
                                               autocomplete="off"
                                               disabled>

                                        <div class="producto-resultados-lista"></div>
                                    </div>
                                </td>

                                <td>
                                    <input type="number"
                                           name="CantidadTraslado[]"
                                           class="form-control cantidad-traslado"
                                           min="0.0001"
                                           step="0.0001"
                                           required>
                                </td>

                                <td>
                                    <select name="IdUnidadMedida[]"
                                            class="form-select unidad-traslado"
                                            required
                                            disabled>
                                        <option value="">Producto</option>
                                    </select>
                                </td>

                                <td>
                                    <small class="text-muted conversion-texto">Seleccione producto</small>
                                </td>

                                <td class="text-center">
                                    <button type="button" class="btn-action btn-disable-custom btnEliminarFilaTraslado">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-save me-2"></i>Guardar traslado
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bodegaOrigen = document.getElementById('IdBodegaOrigen');
    const bodegaDestino = document.getElementById('IdBodegaDestino');
    const tbody = document.querySelector('#tablaDetalleTraslado tbody');
    const btnAgregarFila = document.getElementById('btnAgregarFilaTraslado');
    const alerta = document.getElementById('alertaTraslado');
    const form = document.getElementById('formTraslado');

    let productosDisponibles = [];

    function mostrarAlerta(mensaje) {
        alerta.textContent = mensaje;
        alerta.classList.remove('d-none');
    }

    function ocultarAlerta() {
        alerta.textContent = '';
        alerta.classList.add('d-none');
    }

    function plantillaFila() {
        return `
            <tr>
                <td class="position-relative">
                    <input type="hidden" name="IdProducto[]" class="producto-id-hidden">

                    <div class="producto-busqueda-wrap">
                        <input type="text"
                               class="form-control producto-busqueda-input"
                               placeholder="Buscar producto disponible"
                               autocomplete="off"
                               ${productosDisponibles.length === 0 ? 'disabled' : ''}>

                        <div class="producto-resultados-lista"></div>
                    </div>
                </td>

                <td>
                    <input type="number"
                           name="CantidadTraslado[]"
                           class="form-control cantidad-traslado"
                           min="0.0001"
                           step="0.0001"
                           required>
                </td>

                <td>
                    <select name="IdUnidadMedida[]"
                            class="form-select unidad-traslado"
                            required
                            disabled>
                        <option value="">Producto</option>
                    </select>
                </td>

                <td>
                    <small class="text-muted conversion-texto">Seleccione producto</small>
                </td>

                <td class="text-center">
                    <button type="button" class="btn-action btn-disable-custom btnEliminarFilaTraslado">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    }

    function limpiarFilas() {
        tbody.innerHTML = plantillaFila();
    }

    function habilitarBuscadores() {
        document.querySelectorAll('.producto-busqueda-input').forEach(input => {
            input.disabled = productosDisponibles.length === 0;
        });
    }

    async function cargarProductosPorBodega(idBodega) {
        productosDisponibles = [];
        limpiarFilas();
        habilitarBuscadores();

        if (!idBodega) return;

        try {
            const resp = await fetch(`index.php?url=traslados/productosPorBodega&id_bodega=${idBodega}`);
            const data = await resp.json();

            productosDisponibles = Array.isArray(data) ? data : [];
            habilitarBuscadores();

            if (productosDisponibles.length === 0) {
                mostrarAlerta('La bodega origen no tiene productos disponibles.');
            } else {
                ocultarAlerta();
            }

        } catch (error) {
            mostrarAlerta('No fue posible cargar los productos de la bodega origen.');
        }
    }

    async function cargarUnidadesPorProducto(fila, idProducto) {
        const selectUnidad = fila.querySelector('.unidad-traslado');
        const conversionTexto = fila.querySelector('.conversion-texto');

        selectUnidad.innerHTML = '<option value="">Cargando...</option>';
        selectUnidad.disabled = true;
        conversionTexto.textContent = 'Cargando unidades...';

        try {
            const resp = await fetch(`index.php?url=traslados/unidadesPorProducto&id_producto=${idProducto}`);
            const data = await resp.json();

            selectUnidad.innerHTML = '<option value="">Seleccione</option>';

            if (!Array.isArray(data) || data.length === 0) {
                selectUnidad.innerHTML = '<option value="">Sin unidades</option>';
                conversionTexto.textContent = 'Sin unidades configuradas';
                return;
            }

            data.forEach(item => {
                const option = document.createElement('option');

                option.value = item.IdUnidadMedida;
                option.dataset.factor = item.FactorConversion;
                option.dataset.abreviatura = item.AbreviaturaUnidadMedida;
                option.textContent = `${item.NombreUnidadMedida} (${item.AbreviaturaUnidadMedida})`;

                selectUnidad.appendChild(option);
            });

            selectUnidad.disabled = false;
            conversionTexto.textContent = 'Seleccione unidad y cantidad';

        } catch (error) {
            selectUnidad.innerHTML = '<option value="">Error</option>';
            conversionTexto.textContent = 'Error al cargar unidades';
        }
    }

    function actualizarConversionFila(fila) {
        const cantidad = fila.querySelector('.cantidad-traslado');
        const unidad = fila.querySelector('.unidad-traslado');
        const conversionTexto = fila.querySelector('.conversion-texto');
        const inputProducto = fila.querySelector('.producto-busqueda-input');

        const stock = parseFloat(inputProducto.dataset.stock || 0);
        const unidadBase = inputProducto.dataset.unidadBase || '';

        if (!cantidad.value || !unidad.value) {
            conversionTexto.textContent = `Stock: ${stock} ${unidadBase}`;
            return;
        }

        const cantidadSolicitada = parseFloat(cantidad.value || 0);
        const selectedUnidad = unidad.options[unidad.selectedIndex];
        const factor = parseFloat(selectedUnidad.dataset.factor || 0);

        if (cantidadSolicitada <= 0 || factor <= 0) {
            conversionTexto.textContent = `Stock: ${stock} ${unidadBase}`;
            return;
        }

        const cantidadBase = cantidadSolicitada * factor;

        conversionTexto.textContent =
            `${cantidadBase.toFixed(4)} ${unidadBase} / Stock: ${stock} ${unidadBase}`;
    }

    function productoYaSeleccionado(idProducto, filaActual) {
        let repetido = false;

        tbody.querySelectorAll('tr').forEach(fila => {
            if (fila === filaActual) return;

            const hidden = fila.querySelector('.producto-id-hidden');
            if (hidden.value === idProducto) {
                repetido = true;
            }
        });

        return repetido;
    }

    bodegaOrigen.addEventListener('change', function () {
        cargarProductosPorBodega(this.value);
    });

    btnAgregarFila.addEventListener('click', function () {
        tbody.insertAdjacentHTML('beforeend', plantillaFila());
    });

    tbody.addEventListener('click', async function (e) {
        const btnEliminar = e.target.closest('.btnEliminarFilaTraslado');

        if (btnEliminar) {
            if (tbody.querySelectorAll('tr').length > 1) {
                btnEliminar.closest('tr').remove();
            }
            return;
        }

        const item = e.target.closest('.autocomplete-item');

        if (item) {
            const fila = item.closest('tr');
            const idProducto = item.dataset.id;

            if (productoYaSeleccionado(idProducto, fila)) {
                mostrarAlerta('Ese producto ya fue agregado al traslado.');
                return;
            }

            ocultarAlerta();

            const hidden = fila.querySelector('.producto-id-hidden');
            const input = fila.querySelector('.producto-busqueda-input');
            const lista = fila.querySelector('.producto-resultados-lista');

            hidden.value = idProducto;
            input.value = item.dataset.text;
            input.dataset.stock = item.dataset.stock;
            input.dataset.unidadBase = item.dataset.unidadBase;
            lista.innerHTML = '';

            fila.querySelector('.conversion-texto').textContent =
                `Stock: ${item.dataset.stock} ${item.dataset.unidadBase}`;

            await cargarUnidadesPorProducto(fila, idProducto);
        }
    });

    tbody.addEventListener('input', function (e) {
        const input = e.target.closest('.producto-busqueda-input');

        if (input) {
            const fila = input.closest('tr');
            const lista = fila.querySelector('.producto-resultados-lista');
            const hidden = fila.querySelector('.producto-id-hidden');
            const q = input.value.trim().toLowerCase();

            hidden.value = '';
            fila.querySelector('.unidad-traslado').innerHTML = '<option value="">Producto</option>';
            fila.querySelector('.unidad-traslado').disabled = true;
            fila.querySelector('.conversion-texto').textContent = 'Seleccione producto';

            lista.innerHTML = '';

            if (q.length < 1) return;

            const resultados = productosDisponibles.filter(item => {
                const texto = `
                    ${item.NombreProducto ?? ''}
                    ${item.DescripcionProducto ?? ''}
                    ${item.CodigoBarrasProducto ?? ''}
                    ${item.NombrePresentacionProducto ?? ''}
                    ${item.NombreTipoProducto ?? ''}
                `.toLowerCase();

                return texto.includes(q);
            });

            if (resultados.length === 0) {
                lista.innerHTML = `<div class="autocomplete-item-empty">Sin resultados</div>`;
                return;
            }

            lista.innerHTML = resultados.map(item => `
                <div class="autocomplete-item"
                     data-id="${item.IdProducto}"
                     data-stock="${item.CantidadExistenciaProductos}"
                     data-unidad-base="${item.AbreviaturaUnidadMedida}"
                     data-text="${item.NombreProducto} | ${item.DescripcionProducto ?? 'Sin descripción'} | Stock: ${item.CantidadExistenciaProductos} ${item.AbreviaturaUnidadMedida}">
                    <strong>${item.NombreProducto}</strong><br>
                    <small>${item.DescripcionProducto ?? 'Sin descripción'} | Stock: ${item.CantidadExistenciaProductos} ${item.AbreviaturaUnidadMedida}</small>
                </div>
            `).join('');
        }

        const cantidad = e.target.closest('.cantidad-traslado');
        if (cantidad) {
            actualizarConversionFila(cantidad.closest('tr'));
        }
    });

    tbody.addEventListener('change', function (e) {
        const unidad = e.target.closest('.unidad-traslado');

        if (unidad) {
            actualizarConversionFila(unidad.closest('tr'));
        }
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.producto-busqueda-wrap')) {
            document.querySelectorAll('.producto-resultados-lista').forEach(el => el.innerHTML = '');
        }
    });

    form.addEventListener('submit', function (e) {
        ocultarAlerta();

        if (!bodegaOrigen.value || !bodegaDestino.value) {
            e.preventDefault();
            mostrarAlerta('Debe seleccionar bodega origen y destino.');
            return;
        }

        if (bodegaOrigen.value === bodegaDestino.value) {
            e.preventDefault();
            mostrarAlerta('La bodega origen y destino no pueden ser la misma.');
            return;
        }

        let hayDetalle = false;
        let error = '';

        tbody.querySelectorAll('tr').forEach(fila => {
            const idProducto = fila.querySelector('.producto-id-hidden').value;
            const cantidad = parseFloat(fila.querySelector('.cantidad-traslado').value || 0);
            const unidad = fila.querySelector('.unidad-traslado');
            const inputProducto = fila.querySelector('.producto-busqueda-input');

            if (!idProducto && cantidad === 0 && !unidad.value) {
                return;
            }

            if (!idProducto || cantidad <= 0 || !unidad.value) {
                error = 'Todas las filas agregadas deben tener producto, cantidad y unidad.';
                return;
            }

            const stock = parseFloat(inputProducto.dataset.stock || 0);
            const factor = parseFloat(unidad.options[unidad.selectedIndex].dataset.factor || 0);
            const cantidadBase = cantidad * factor;

            if (cantidadBase > stock) {
                error = `Stock insuficiente en el producto: ${inputProducto.value}`;
                return;
            }

            hayDetalle = true;
        });

        if (error !== '') {
            e.preventDefault();
            mostrarAlerta(error);
            return;
        }

        if (!hayDetalle) {
            e.preventDefault();
            mostrarAlerta('Debe agregar al menos un producto al traslado.');
        }
    });
});
</script>


<?php require_once __DIR__ . '/../layouts/footer.php'; ?>