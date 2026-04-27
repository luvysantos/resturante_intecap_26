console.log('recetas.js cargado correctamente');
document.addEventListener('DOMContentLoaded', function () {

    let productoSeleccionado = {
        id: null,
        nombre: '',
        costo: 0
    };

    document.querySelectorAll('.btn-editar-receta').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_IdReceta').value = this.dataset.id || '';
            document.getElementById('edit_NombreReceta').value = this.dataset.nombre || '';
            document.getElementById('edit_TamanioPorcionReceta').value = this.dataset.tamanio || '';
            document.getElementById('edit_NumeroPorcionesReceta').value = this.dataset.porciones || '';
            document.getElementById('edit_TemperaturaCelciusServicioReceta').value = this.dataset.celcius || '';
            document.getElementById('edit_TemperaturaFahrenheitReceta').value = this.dataset.fahrenheit || '';
            document.getElementById('edit_TiempoElaboracionMinutosReceta').value = this.dataset.tiempo || '';
            document.getElementById('edit_CodigoIntecapReceta').value = this.dataset.codigo || '';
            document.getElementById('edit_ProcedimientoReceta').value = this.dataset.procedimiento || '';
            document.getElementById('edit_IdClasificacionReceta').value = this.dataset.clasificacion || '';
            document.getElementById('edit_IdOrigenReceta').value = this.dataset.origen || '';
        });
    });

    document.querySelectorAll('.btn-cambiar-estado-receta').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('estado_IdReceta').value = this.dataset.id || '';
            document.getElementById('estado_accion_receta').textContent = this.dataset.label || '';
            document.getElementById('estado_nombre_receta').textContent = this.dataset.nombre || '';
        });
    });

    document.querySelectorAll('.btn-ver-detalle-receta').forEach(btn => {
        btn.addEventListener('click', function () {
            const idReceta = this.dataset.id;
            const nombreReceta = this.dataset.nombre;

            document.getElementById('detalle_IdReceta').value = idReceta;
            document.getElementById('detalle_nombre_receta').textContent = nombreReceta;

            limpiarCamposIngrediente();
            cargarDetalleReceta(idReceta);
        });
    });

    const inputBuscarProducto = document.getElementById('buscarProductoReceta');
    const resultadosProductos = document.getElementById('resultadosProductosReceta');

    if (inputBuscarProducto) {
        inputBuscarProducto.addEventListener('input', function () {
            const q = this.value.trim();

            document.getElementById('detalle_IdProducto').value = '';

            productoSeleccionado = {
                id: null,
                nombre: '',
                costo: 0
            };

            actualizarPreviewCosto();

            if (q.length < 1) {
                resultadosProductos.innerHTML = '';
                resultadosProductos.classList.add('d-none');
                return;
            }

            fetch(`index.php?url=receta/buscarProductoAjax&q=${encodeURIComponent(q)}`)
                .then(response => response.json())
                .then(data => {
                    if (!data || data.length === 0) {
                        resultadosProductos.innerHTML = `
                            <div class="list-group-item text-muted">
                                No se encontraron productos.
                            </div>
                        `;
                        resultadosProductos.classList.remove('d-none');
                        return;
                    }

                    let html = '';

                    data.forEach(producto => {
                        const costo = parseFloat(producto.CostoUnitarioProducto || 0);

                        html += `
                            <button
                                type="button"
                                class="list-group-item list-group-item-action item-producto-receta"
                                data-id="${producto.IdProducto}"
                                data-nombre="${escapeHtml(producto.NombreProducto)}"
                                data-costo="${costo}"
                            >
                                <div class="fw-semibold">${escapeHtml(producto.NombreProducto)}</div>
                                <small class="text-muted">
                                    ${escapeHtml(producto.DescripcionProducto || '')}
                                    ${producto.NombrePresentacionProducto ? ' | ' + escapeHtml(producto.NombrePresentacionProducto) : ''}
                                    ${producto.CodigoBarrasProducto ? ' | Código: ' + escapeHtml(producto.CodigoBarrasProducto) : ''}
                                    | Costo: Q${costo.toFixed(2)}
                                </small>
                            </button>
                        `;
                    });

                    resultadosProductos.innerHTML = html;
                    resultadosProductos.classList.remove('d-none');

                    document.querySelectorAll('.item-producto-receta').forEach(item => {
                        item.addEventListener('click', function () {
                            productoSeleccionado = {
                                id: this.dataset.id,
                                nombre: this.dataset.nombre,
                                costo: parseFloat(this.dataset.costo || 0)
                            };

                            inputBuscarProducto.value = productoSeleccionado.nombre;
                            document.getElementById('detalle_IdProducto').value = productoSeleccionado.id;

                            resultadosProductos.innerHTML = '';
                            resultadosProductos.classList.add('d-none');

                            actualizarPreviewCosto();
                        });
                    });
                })
                .catch(error => {
                    console.error(error);
                    resultadosProductos.innerHTML = `
                        <div class="list-group-item text-danger">
                            Error al buscar productos.
                        </div>
                    `;
                    resultadosProductos.classList.remove('d-none');
                });
        });
    }

    const inputCantidad = document.getElementById('detalle_CantidadUtilizadaDetalleReceta');

    if (inputCantidad) {
        inputCantidad.addEventListener('input', actualizarPreviewCosto);
    }

    const formDetalle = document.getElementById('formDetalleReceta');

    if (formDetalle) {
        formDetalle.addEventListener('submit', function (e) {
            e.preventDefault();

            const idReceta = document.getElementById('detalle_IdReceta').value;
            const idProducto = document.getElementById('detalle_IdProducto').value;
            const cantidad = parseFloat(document.getElementById('detalle_CantidadUtilizadaDetalleReceta').value || 0);

            if (!idProducto) {
                alert('Debes seleccionar un producto de la lista.');
                return;
            }

            if (cantidad <= 0) {
                alert('La cantidad utilizada debe ser mayor a 0.');
                return;
            }

            const formData = new FormData(formDetalle);
            formData.append('ajax', '1');

            fetch('index.php?url=receta/agregarDetalle', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(resp => {
                    if (resp.ok) {
                        limpiarCamposIngrediente();
                        cargarDetalleReceta(idReceta);
                    } else {
                        alert('No fue posible agregar el ingrediente.');
                    }
                })
                .catch(error => {
                    console.error(error);
                    alert('Error al agregar el ingrediente.');
                });
        });
    }

    document.addEventListener('click', function (e) {
        if (
            resultadosProductos &&
            inputBuscarProducto &&
            !resultadosProductos.contains(e.target) &&
            e.target !== inputBuscarProducto
        ) {
            resultadosProductos.classList.add('d-none');
        }
    });

    function actualizarPreviewCosto() {
        const preview = document.getElementById('previewCostoIngrediente');
        const nombre = document.getElementById('preview_nombre_producto');
        const costo = document.getElementById('preview_costo_unitario');
        const subtotal = document.getElementById('preview_subtotal_producto');
        const cantidadInput = document.getElementById('detalle_CantidadUtilizadaDetalleReceta');

        if (!preview || !nombre || !costo || !subtotal || !cantidadInput) return;

        const cantidad = parseFloat(cantidadInput.value || 0);
        const costoUnitario = parseFloat(productoSeleccionado.costo || 0);
        const subtotalCalculado = cantidad * costoUnitario;

        if (!productoSeleccionado.id) {
            preview.classList.add('d-none');
            nombre.textContent = '';
            costo.textContent = '0.00';
            subtotal.textContent = '0.00';
            return;
        }

        preview.classList.remove('d-none');
        nombre.textContent = productoSeleccionado.nombre;
        costo.textContent = costoUnitario.toFixed(2);
        subtotal.textContent = subtotalCalculado.toFixed(2);
    }

    function limpiarCamposIngrediente() {
        const inputProducto = document.getElementById('buscarProductoReceta');
        const hiddenProducto = document.getElementById('detalle_IdProducto');
        const cantidad = document.getElementById('detalle_CantidadUtilizadaDetalleReceta');
        const unidad = document.querySelector('[name="UnidadMedidaUtilizadaDetalleReceta"]');
        const merma = document.querySelector('[name="CantidadMerma"]');
        const especificaciones = document.querySelector('[name="EspecificacionesTDetalleReceta"]');
        const resultados = document.getElementById('resultadosProductosReceta');
        const preview = document.getElementById('previewCostoIngrediente');

        if (inputProducto) inputProducto.value = '';
        if (hiddenProducto) hiddenProducto.value = '';
        if (cantidad) cantidad.value = '';
        if (unidad) unidad.value = '';
        if (merma) merma.value = '0';
        if (especificaciones) especificaciones.value = '';

        if (resultados) {
            resultados.innerHTML = '';
            resultados.classList.add('d-none');
        }

        if (preview) preview.classList.add('d-none');

        productoSeleccionado = {
            id: null,
            nombre: '',
            costo: 0
        };
    }
});

function cargarDetalleReceta(idReceta) {
    const tabla = document.getElementById('tablaDetalleReceta');

    if (!tabla) return;

    tabla.innerHTML = `
        <tr>
            <td colspan="8" class="text-center text-muted py-4">
                Cargando ingredientes...
            </td>
        </tr>
    `;

    fetch(`index.php?url=receta/detalleAjax&id=${idReceta}`)
        .then(response => response.json())
        .then(data => {
            if (!data || data.length === 0) {
                tabla.innerHTML = `
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <div>Esta receta aún no tiene ingredientes agregados.</div>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            let html = '';
            let total = 0;

            data.forEach(item => {
                const subtotal = parseFloat(item.SubtotalDetalleReceta || 0);
                total += subtotal;

                html += `
                    <tr>
                        <td>
                            <div class="product-name">${escapeHtml(item.NombreProducto || '')}</div>
                            <small class="text-muted">${escapeHtml(item.DescripcionProducto || '')}</small>
                        </td>
                        <td>${escapeHtml(item.NombrePresentacionProducto || 'N/A')}</td>
                        <td>${parseFloat(item.CantidadUtilizadaDetalleReceta || 0).toFixed(2)}</td>
                        <td>${escapeHtml(item.UnidadMedidaUtilizadaDetalleReceta || '')}</td>
                        <td>Q${parseFloat(item.CostoUnitarioDetalleReceta || 0).toFixed(2)}</td>
                        <td>${parseFloat(item.CantidadMerma || 0).toFixed(2)}</td>
                        <td>
                            <span class="code-chip">
                                Q${subtotal.toFixed(2)}
                            </span>
                        </td>
                        <td class="text-center">
                            <button 
                                type="button"
                                class="btn-action btn-disable-custom"
                                onclick="quitarIngredienteReceta(${item.IdDetalleReceta}, ${idReceta})"
                                title="Quitar ingrediente"
                            >
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });

            html += `
                <tr>
                    <td colspan="6" class="text-end fw-bold">Costo total receta</td>
                    <td colspan="2">
                        <span class="code-chip fw-bold">
                            Q${total.toFixed(2)}
                        </span>
                    </td>
                </tr>
            `;

            tabla.innerHTML = html;
        })
        .catch(error => {
            console.error(error);
            tabla.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-danger py-4">
                        Error al cargar ingredientes.
                    </td>
                </tr>
            `;
        });
}

function quitarIngredienteReceta(idDetalleReceta, idReceta) {
    if (!confirm('¿Deseas quitar este ingrediente de la receta?')) return;

    const formData = new FormData();
    formData.append('IdDetalleReceta', idDetalleReceta);
    formData.append('IdReceta', idReceta);
    formData.append('ajax', '1');

    fetch('index.php?url=receta/quitarDetalle', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(resp => {
            if (resp.ok) {
                cargarDetalleReceta(idReceta);
            } else {
                alert('No fue posible quitar el ingrediente.');
            }
        })
        .catch(error => {
            console.error(error);
            alert('Error al quitar el ingrediente.');
        });
}

function escapeHtml(text) {
    return String(text ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}