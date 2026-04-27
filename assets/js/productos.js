alert('productos.js cargado');
document.addEventListener('DOMContentLoaded', function () {
    const inputProducto = document.getElementById('productoBusqueda');
    const hiddenProductoId = document.getElementById('productoResumenId');
    const autocompleteBox = document.getElementById('autocompleteProductos');

    if (!inputProducto || !hiddenProductoId || !autocompleteBox) return;

    const items = Array.from(autocompleteBox.querySelectorAll('.autocomplete-item'));
    let activeIndex = -1;

    function mostrarLista() {
        autocompleteBox.classList.remove('d-none');
    }

    function ocultarLista() {
        autocompleteBox.classList.add('d-none');
        activeIndex = -1;
        items.forEach(item => item.classList.remove('active'));
    }

    function filtrarLista(texto) {
        const valor = texto.trim().toLowerCase();
        let visibles = 0;

        items.forEach(item => {
            const nombre = item.dataset.nombre.toLowerCase();
            const coincide = nombre.includes(valor);

            if (valor !== '' && coincide) {
                item.style.display = 'block';
                visibles++;
            } else {
                item.style.display = 'none';
                item.classList.remove('active');
            }
        });

        if (valor !== '' && visibles > 0) {
            mostrarLista();
        } else {
            ocultarLista();
        }
    }

    function seleccionarItem(item) {
        inputProducto.value = item.dataset.nombre;
        hiddenProductoId.value = item.dataset.id;
        ocultarLista();
    }

    function obtenerItemsVisibles() {
        return items.filter(item => item.style.display !== 'none');
    }

    inputProducto.addEventListener('input', function () {
        hiddenProductoId.value = '';
        filtrarLista(this.value);
    });

    inputProducto.addEventListener('focus', function () {
        if (this.value.trim() !== '') {
            filtrarLista(this.value);
        }
    });

    items.forEach(item => {
        item.addEventListener('click', function () {
            seleccionarItem(this);
        });
    });

    inputProducto.addEventListener('keydown', function (e) {
        const visibles = obtenerItemsVisibles();

        if (!visibles.length) return;

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            activeIndex = (activeIndex + 1) % visibles.length;
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            activeIndex = (activeIndex - 1 + visibles.length) % visibles.length;
        } else if (e.key === 'Enter') {
            if (activeIndex >= 0 && visibles[activeIndex]) {
                e.preventDefault();
                seleccionarItem(visibles[activeIndex]);
            }
            return;
        } else if (e.key === 'Escape') {
            ocultarLista();
            return;
        } else {
            return;
        }

        visibles.forEach(item => item.classList.remove('active'));
        if (visibles[activeIndex]) {
            visibles[activeIndex].classList.add('active');
        }
    });

    document.addEventListener('click', function (e) {
        if (!autocompleteBox.contains(e.target) && e.target !== inputProducto) {
            ocultarLista();
        }
    });

    const formularioReporte = inputProducto.closest('form');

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



document.addEventListener('DOMContentLoaded', function () {

    // =========================
    // EDITAR PRODUCTO
    // =========================
    document.querySelectorAll('.btn-editar-producto').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id') || '';
            const nombre = this.getAttribute('data-nombre') || '';
            const descripcion = this.getAttribute('data-descripcion') || '';
            const codigo = this.getAttribute('data-codigo') || '';
            const tipo = this.getAttribute('data-tipo') || '';
            const presentacion = this.getAttribute('data-presentacion') || '';
            const factor = this.getAttribute('data-factor') || '';
            const unidad = this.getAttribute('data-unidad') || '';

            document.getElementById('edit_IdProducto').value = id;
            document.getElementById('edit_NombreProducto').value = nombre;
            document.getElementById('edit_DescripcionProducto').value = descripcion;
            document.getElementById('edit_CodigoBarrasProducto').value = codigo;
            document.getElementById('edit_IdTipoProducto').value = tipo;
            document.getElementById('edit_IdPresentacionProducto').value = presentacion;
            document.getElementById('edit_FactorConversionProducto').value = factor;
            document.getElementById('edit_IdUnidadControl').value = unidad;
        });
    });

    // =========================
    // CAMBIAR ESTADO PRODUCTO
    // =========================
    document.querySelectorAll('.btn-cambiar-estado').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('estado_IdProducto').value = this.getAttribute('data-id') || '';
            document.getElementById('estado_EstadoProducto').value = this.getAttribute('data-estado') || '';
            document.getElementById('estado_nombre_producto').textContent = this.getAttribute('data-nombre') || '';
            document.getElementById('estado_accion_texto').textContent = this.getAttribute('data-label') || '';
        });
    });

    // =========================
    // AUTOFACTOR NUEVO PRODUCTO
    // =========================
    const modalNuevo = document.getElementById('modalNuevoProducto');

    if (modalNuevo) {
        const formNuevo = modalNuevo.querySelector('form');
        const tipoNuevo = modalNuevo.querySelector('select[name="IdTipoProducto"]');
        const presentacionNuevo = modalNuevo.querySelector('select[name="IdPresentacionProducto"]');
        const factorNuevo = modalNuevo.querySelector('input[name="FactorConversionProducto"]');
        const unidadNuevo = modalNuevo.querySelector('select[name="IdUnidadControl"]');

        function textoSelect(select) {
            if (!select || select.selectedIndex < 0) return '';
            return select.options[select.selectedIndex].textContent.toLowerCase().trim();
        }

        function seleccionarUnidadPorAbreviatura(abrev) {
            if (!unidadNuevo) return;

            const buscar = `(${abrev})`;

            for (const option of unidadNuevo.options) {
                const texto = option.textContent.toLowerCase();

                if (texto.includes(buscar)) {
                    unidadNuevo.value = option.value;
                    return;
                }
            }
        }

        function obtenerBoxValidacion() {
            let box = document.getElementById('validacionProductoBox');

            if (!box) {
                box = document.createElement('div');
                box.id = 'validacionProductoBox';
                box.className = 'alert d-none';
                modalNuevo.querySelector('.modal-body').prepend(box);
            }

            return box;
        }

        function mostrarMensaje(mensaje, tipo = 'warning') {
            const box = obtenerBoxValidacion();
            box.className = `alert alert-${tipo}`;
            box.textContent = mensaje;
            box.classList.remove('d-none');
        }

        function ocultarMensaje() {
            const box = document.getElementById('validacionProductoBox');
            if (box) {
                box.classList.add('d-none');
                box.textContent = '';
            }
        }

        function aplicarAutoFactor() {
            const tipo = textoSelect(tipoNuevo);
            const presentacion = textoSelect(presentacionNuevo);

            // Unidad sugerida según tipo
            if (
                tipo.includes('grano') ||
                tipo.includes('condimento') ||
                tipo.includes('carne')
            ) {
                seleccionarUnidadPorAbreviatura('lb');
            }

            if (
                tipo.includes('bebida') ||
                tipo.includes('lácteo') ||
                tipo.includes('lacteo')
            ) {
                seleccionarUnidadPorAbreviatura('l');
            }

            if (tipo.includes('empaque')) {
                seleccionarUnidadPorAbreviatura('und');
            }

            // Factor sugerido según presentación
            if (presentacion.includes('quintal')) {
                factorNuevo.value = '100';
            } else if (
                presentacion.includes('unidad') ||
                presentacion.includes('bolsa') ||
                presentacion.includes('caja') ||
                presentacion.includes('botella') ||
                presentacion.includes('lata') ||
                presentacion.includes('saco')
            ) {
                if (!factorNuevo.value || parseFloat(factorNuevo.value) <= 0) {
                    factorNuevo.value = '1';
                }
            }

            validarProducto(false);
        }

        function validarProducto(bloquear) {
            ocultarMensaje();

            const tipo = textoSelect(tipoNuevo);
            const presentacion = textoSelect(presentacionNuevo);
            const unidad = textoSelect(unidadNuevo);
            const factor = parseFloat(factorNuevo.value || 0);

            if (!tipoNuevo.value || !presentacionNuevo.value || !unidadNuevo.value) {
                if (bloquear) {
                    mostrarMensaje('Debe seleccionar tipo de producto, presentación y unidad de control.', 'danger');
                }
                return false;
            }

            if (factor <= 0) {
                mostrarMensaje('El factor de conversión debe ser mayor a 0.', 'danger');
                return false;
            }

            if (
                (tipo.includes('grano') || tipo.includes('condimento') || tipo.includes('carne')) &&
                !unidad.includes('(lb)')
            ) {
                mostrarMensaje('Para granos, condimentos o carnes se recomienda usar Libra (lb) como unidad de control.', 'warning');
                return false;
            }

            if (
                (tipo.includes('bebida') || tipo.includes('lácteo') || tipo.includes('lacteo')) &&
                !unidad.includes('(l)')
            ) {
                mostrarMensaje('Para bebidas o lácteos se recomienda usar Litro (l) como unidad de control.', 'warning');
                return false;
            }

            if (
                tipo.includes('empaque') &&
                !unidad.includes('(und)')
            ) {
                mostrarMensaje('Para empaques se recomienda usar Unidad (und) como unidad de control.', 'warning');
                return false;
            }

            if (
                presentacion.includes('quintal') &&
                !unidad.includes('(lb)')
            ) {
                mostrarMensaje('La presentación Quintal debe controlarse en Libras (lb).', 'danger');
                return false;
            }

            if (
                presentacion.includes('quintal') &&
                factor !== 100
            ) {
                mostrarMensaje('Para Quintal el factor recomendado es 100.', 'warning');
                return false;
            }

            return true;
        }

        tipoNuevo.addEventListener('change', aplicarAutoFactor);
        presentacionNuevo.addEventListener('change', aplicarAutoFactor);
        unidadNuevo.addEventListener('change', function () {
            validarProducto(false);
        });
        factorNuevo.addEventListener('input', function () {
            validarProducto(false);
        });

        formNuevo.addEventListener('submit', function (e) {
            if (!validarProducto(true)) {
                e.preventDefault();
            }
        });

        modalNuevo.addEventListener('hidden.bs.modal', function () {
            ocultarMensaje();
            formNuevo.reset();
        });
    }

});