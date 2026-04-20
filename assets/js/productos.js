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