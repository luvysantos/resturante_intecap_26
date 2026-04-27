document.addEventListener('DOMContentLoaded', function () {

    let costoRecetaSeleccionada = 0;

    document.querySelectorAll('.btn-editar-menu').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_IdMenu').value = this.dataset.id;
            document.getElementById('edit_NombreMenu').value = this.dataset.nombre;
            document.getElementById('edit_IdTipoServicio').value = this.dataset.tipo;
            document.getElementById('edit_CantidadPorcionesMenu').value = this.dataset.porciones;
            document.getElementById('edit_PrecioVentaMenu').value = this.dataset.precio;
        });
    });

    document.querySelectorAll('.btn-cambiar-estado-menu').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('estado_IdMenu').value = this.dataset.id;
            document.getElementById('estado_accion_menu').textContent = this.dataset.label;
            document.getElementById('estado_nombre_menu').textContent = this.dataset.nombre;
        });
    });

    document.querySelectorAll('.btn-ver-detalle-menu').forEach(btn => {
        btn.addEventListener('click', function () {
            const idMenu = this.dataset.id;
            const nombreMenu = this.dataset.nombre;

            document.getElementById('detalle_IdMenuPrincipal').value = idMenu;
            document.getElementById('detalle_nombre_menu').textContent = nombreMenu;

            limpiarBuscadorReceta();
            cargarDetalleMenu(idMenu);
        });
    });

    const inputBuscar = document.getElementById('buscarRecetaMenu');
    const resultados = document.getElementById('resultadosRecetasMenu');
    const cantidadInput = document.querySelector('input[name="CantidadDetalleMenuPrincipal"]');

    if (inputBuscar) {
        inputBuscar.addEventListener('input', function () {
            const q = this.value.trim();

            document.getElementById('IdRecetaSeleccionada').value = '';
            costoRecetaSeleccionada = 0;
            actualizarCostoTiempoReal();

            if (q.length < 2) {
                resultados.classList.add('d-none');
                resultados.innerHTML = '';
                return;
            }

            fetch(`index.php?url=menu/buscarRecetaAjax&q=${encodeURIComponent(q)}`)
                .then(response => response.json())
                .then(data => {
                    if (!data || data.length === 0) {
                        resultados.innerHTML = `
                            <div class="list-group-item text-muted">
                                No se encontraron recetas.
                            </div>
                        `;
                        resultados.classList.remove('d-none');
                        return;
                    }

                    let html = '';

                    data.forEach(receta => {
                        html += `
                            <button 
                                type="button"
                                class="list-group-item list-group-item-action item-receta-menu"
                                data-id="${receta.IdReceta}"
                                data-nombre="${receta.NombreReceta}"
                                data-costo="${receta.CostoTotalReceta}"
                            >
                                <strong>${receta.NombreReceta}</strong>
                                <br>
                                <small>Costo: Q${parseFloat(receta.CostoTotalReceta || 0).toFixed(2)}</small>
                            </button>
                        `;
                    });

                    resultados.innerHTML = html;
                    resultados.classList.remove('d-none');

                    document.querySelectorAll('.item-receta-menu').forEach(item => {
                        item.addEventListener('click', function () {
                            inputBuscar.value = this.dataset.nombre;
                            document.getElementById('IdRecetaSeleccionada').value = this.dataset.id;
                            costoRecetaSeleccionada = parseFloat(this.dataset.costo || 0);

                            resultados.classList.add('d-none');
                            resultados.innerHTML = '';

                            actualizarCostoTiempoReal();
                        });
                    });
                });
        });
    }

    if (cantidadInput) {
        cantidadInput.addEventListener('input', actualizarCostoTiempoReal);
    }

    const formDetalle = document.querySelector('#modalDetalleMenu form');

    if (formDetalle) {
        formDetalle.addEventListener('submit', function (e) {
            const idReceta = document.getElementById('IdRecetaSeleccionada').value;

            if (!idReceta) {
                e.preventDefault();
                alert('Debes seleccionar una receta de la lista.');
            }
        });
    }

    function actualizarCostoTiempoReal() {
        const cantidad = parseFloat(cantidadInput?.value || 0);
        const subtotal = cantidad * costoRecetaSeleccionada;

        let preview = document.getElementById('previewCostoReceta');

        if (!preview && cantidadInput) {
            preview = document.createElement('div');
            preview.id = 'previewCostoReceta';
            preview.className = 'alert alert-light border mt-3 mb-0';
            cantidadInput.closest('.modal-body').prepend(preview);
        }

        if (preview) {
            preview.innerHTML = `
                <strong>Costo estimado:</strong> 
                Q${subtotal.toFixed(2)}
            `;
        }
    }

    function limpiarBuscadorReceta() {
        const input = document.getElementById('buscarRecetaMenu');
        const hidden = document.getElementById('IdRecetaSeleccionada');
        const resultados = document.getElementById('resultadosRecetasMenu');
        const preview = document.getElementById('previewCostoReceta');

        if (input) input.value = '';
        if (hidden) hidden.value = '';
        if (resultados) {
            resultados.innerHTML = '';
            resultados.classList.add('d-none');
        }
        if (preview) preview.remove();

        costoRecetaSeleccionada = 0;
    }
});

function cargarDetalleMenu(idMenu) {
    const tabla = document.getElementById('tablaDetalleMenu');

    tabla.innerHTML = `
        <tr>
            <td colspan="5" class="text-center text-muted py-4">
                Cargando detalle...
            </td>
        </tr>
    `;

    fetch(`index.php?url=menu/detalleAjax&id=${idMenu}`)
        .then(response => response.json())
        .then(data => {
            if (!data || data.length === 0) {
                tabla.innerHTML = `
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <div>Este menú aún no tiene recetas.</div>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            let total = 0;
            let html = '';

            data.forEach(item => {
                const subtotal = parseFloat(item.SubtotalDetalle || 0);
                total += subtotal;

                html += `
                    <tr>
                        <td><div class="product-name">${item.NombreReceta}</div></td>
                        <td>${item.CantidadDetalleMenuPrincipal}</td>
                        <td>Q${parseFloat(item.CostoTotalReceta || 0).toFixed(2)}</td>
                        <td><span class="code-chip">Q${subtotal.toFixed(2)}</span></td>
                        <td class="text-center">
                            <form action="index.php?url=menu/quitarDetalle" method="POST" class="d-inline">
                                <input type="hidden" name="IdDetalleMenuPrinicpal" value="${item.IdDetalleMenuPrinicpal}">
                                <button type="submit" class="btn-action btn-disable-custom" onclick="return confirm('¿Quitar receta?')">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                `;
            });

            html += `
                <tr>
                    <td colspan="3" class="text-end fw-bold">Total</td>
                    <td colspan="2">
                        <span class="code-chip fw-bold">Q${total.toFixed(2)}</span>
                    </td>
                </tr>
            `;

            tabla.innerHTML = html;
        });
}