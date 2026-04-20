document.addEventListener('DOMContentLoaded', function () {
    const botonesEditar = document.querySelectorAll('.btn-editar-bodega');
    const botonesEstado = document.querySelectorAll('.btn-cambiar-estado-bodega');

    botonesEditar.forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('edit_IdBodega').value = this.dataset.id || '';
            document.getElementById('edit_Ubicacion').value = this.dataset.ubicacion || '';
            document.getElementById('edit_DescripcionBodega').value = this.dataset.descripcion || '';
            document.getElementById('edit_IdTipoBodega').value = this.dataset.tipo || '';
        });
    });

    botonesEstado.forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('estado_IdBodega').value = this.dataset.id || '';
            document.getElementById('estado_nombre_bodega').textContent = this.dataset.ubicacion || '';
        });
    });
});