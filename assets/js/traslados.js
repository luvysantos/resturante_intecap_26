document.addEventListener('DOMContentLoaded', function () {
    const bodegaOrigen = document.getElementById('id_bodega_origen');
    const bodegaDestino = document.getElementById('id_bodega_destino');
    const producto = document.getElementById('id_producto');
    const unidad = document.getElementById('id_unidad_medida');
    const cantidad = document.getElementById('cantidad');
    const alerta = document.getElementById('alertaTraslado');
    const stockTexto = document.getElementById('stockTexto');
    const form = document.getElementById('formTraslado');

    let stockActual = 0;
    let unidadBase = '';

    function mostrarAlerta(mensaje) {
        alerta.textContent = mensaje;
        alerta.classList.remove('d-none');
    }

    function ocultarAlerta() {
        alerta.textContent = '';
        alerta.classList.add('d-none');
    }

    bodegaOrigen.addEventListener('change', function () {
        const idBodega = this.value;

        producto.innerHTML = '<option value="">Cargando productos...</option>';
        producto.disabled = true;

        unidad.innerHTML = '<option value="">Seleccione producto...</option>';
        unidad.disabled = true;

        stockTexto.textContent = '';
        stockActual = 0;

        if (!idBodega) return;

        fetch(`index.php?url=traslados/productosPorBodega&id_bodega=${idBodega}`)
            .then(response => response.json())
            .then(data => {
                producto.innerHTML = '<option value="">Seleccione producto...</option>';

                data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.IdProducto;
                    option.dataset.stock = item.CantidadExistenciaProductos;
                    option.dataset.unidad = item.AbreviaturaUnidadMedida;
                    option.textContent = `${item.NombreProducto} - ${item.DescripcionProducto} | Stock: ${item.CantidadExistenciaProductos} ${item.AbreviaturaUnidadMedida}`;
                    producto.appendChild(option);
                });

                producto.disabled = false;
            });
    });

    producto.addEventListener('change', function () {
        const idProducto = this.value;
        const selected = this.options[this.selectedIndex];

        unidad.innerHTML = '<option value="">Cargando unidades...</option>';
        unidad.disabled = true;

        if (!idProducto) return;

        stockActual = parseFloat(selected.dataset.stock || 0);
        unidadBase = selected.dataset.unidad || '';

        stockTexto.textContent = `Stock disponible: ${stockActual} ${unidadBase}`;

        fetch(`index.php?url=traslados/unidadesPorProducto&id_producto=${idProducto}`)
            .then(response => response.json())
            .then(data => {
                unidad.innerHTML = '<option value="">Seleccione unidad...</option>';

                data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.IdUnidadMedida;
                    option.dataset.factor = item.FactorConversion;
                    option.textContent = `${item.NombreUnidadMedida} (${item.AbreviaturaUnidadMedida})`;
                    unidad.appendChild(option);
                });

                unidad.disabled = false;
            });
    });

    form.addEventListener('submit', function (e) {
        ocultarAlerta();

        if (bodegaOrigen.value === bodegaDestino.value) {
            e.preventDefault();
            mostrarAlerta('La bodega origen y destino no pueden ser la misma.');
            return;
        }

        if (!producto.value || !unidad.value || !cantidad.value) {
            e.preventDefault();
            mostrarAlerta('Debe completar todos los campos.');
            return;
        }

        const cantidadSolicitada = parseFloat(cantidad.value);
        const selectedUnidad = unidad.options[unidad.selectedIndex];
        const factor = parseFloat(selectedUnidad.dataset.factor || 0);

        const cantidadBase = cantidadSolicitada * factor;

        if (cantidadBase > stockActual) {
            e.preventDefault();
            mostrarAlerta(`Stock insuficiente. Está intentando trasladar ${cantidadBase.toFixed(4)} ${unidadBase}, pero solo hay ${stockActual} ${unidadBase}.`);
            return;
        }
    });
});