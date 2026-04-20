document.addEventListener('DOMContentLoaded', function () {
    const inputProducto = document.getElementById('productoBusqueda');
    const hiddenProductoId = document.getElementById('productoResumenId');
    const listaProductos = document.getElementById('listaProductos');

    if (inputProducto && hiddenProductoId && listaProductos) {
        inputProducto.addEventListener('input', function () {
            const valorIngresado = this.value.trim().toLowerCase();
            let encontrado = false;

            const opciones = listaProductos.querySelectorAll('option');

            opciones.forEach(opcion => {
                const nombre = opcion.value.trim().toLowerCase();
                const id = opcion.dataset.id;

                if (nombre === valorIngresado) {
                    hiddenProductoId.value = id;
                    encontrado = true;
                }
            });

            if (!encontrado) {
                hiddenProductoId.value = '';
            }
        });
    }

    const formularioReporte = inputProducto ? inputProducto.closest('form') : null;

    if (formularioReporte) {
        formularioReporte.addEventListener('submit', function (e) {
            if (!hiddenProductoId.value) {
                e.preventDefault();
                alert('Seleccione un producto válido de la lista.');
                inputProducto.focus();
            }
        });
    }
});