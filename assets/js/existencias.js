document.addEventListener('DOMContentLoaded', function () {
    const botonesEditar = document.querySelectorAll('.btn-editar-existencia');
    const botonesEstado = document.querySelectorAll('.btn-cambiar-estado-existencia');

    botonesEditar.forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_IdExistenciaProductos').value = this.dataset.id || '';
            document.getElementById('edit_CantidadExistenciaProductos').value = this.dataset.cantidad || '';
            document.getElementById('edit_IdBodega').value = this.dataset.bodega || '';
            document.getElementById('edit_IdProducto').value = this.dataset.producto || '';
        });
    });

    botonesEstado.forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('estado_IdExistenciaProductos').value = this.dataset.id || '';
            document.getElementById('estado_nombre_producto').textContent = this.dataset.producto || '';
            document.getElementById('estado_nombre_bodega').textContent = this.dataset.bodega || '';
        });
    });
});