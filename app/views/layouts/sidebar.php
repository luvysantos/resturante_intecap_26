<aside class="sidebar" id="sidebar">
    <div class="brand-wrap">
        <div class="brand-logo">
            <i class="bi bi-box-seam-fill"></i>
        </div>
        <div class="brand-text">
            <h5>INTECAP</h5>
            <small>Restaurante Escuela</small>
        </div>
    </div>

    <div class="sidebar-section-title">Menú principal</div>

    <nav class="nav flex-column sidebar-nav">
        <a class="nav-link <?= (($_GET['url'] ?? '') === 'dashboard') ? 'active' : '' ?>" href="#">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a class="nav-link <?= (($_GET['url'] ?? '') === 'producto') ? 'active' : '' ?>" href="index.php?url=producto">
            <i class="bi bi-basket2-fill"></i>
            <span>Productos</span>
        </a>
        <a class="nav-link <?= (($_GET['url'] ?? '') === 'ingreso' || ($_GET['url'] ?? '') === 'ingreso/index' || ($_GET['url'] ?? '') === 'ingreso/nuevo') ? 'active' : '' ?>" href="index.php?url=ingreso/index">
            <i class="bi bi-file-earmark-plus-fill"></i>
            <span>Ingresos</span>
        </a>
        <a class="nav-link <?= (($_GET['url'] ?? '') === 'tipoproducto' || ($_GET['url'] ?? '') === 'tipoproducto/index') ? 'active' : '' ?>" href="index.php?url=tipoproducto/index">
            <i class="bi bi-tags-fill"></i>
            <span>Tipos producto</span>
        </a>
        <a class="nav-link <?= (($_GET['url'] ?? '') === 'presentacionproducto' || ($_GET['url'] ?? '') === 'presentacionproducto/index') ? 'active' : '' ?>" href="index.php?url=presentacionproducto/index">
            <i class="bi bi-box-fill"></i>
            <span>Presentaciones</span>
        </a>

        <a class="nav-link <?= (($_GET['url'] ?? '') === 'bodega') ? 'active' : '' ?>" href="index.php?url=bodega">
            <i class="bi bi-building-fill"></i>
            <span>Bodegas</span>
        </a>

        <a class="nav-link <?= (($_GET['url'] ?? '') === 'reporte') ? 'active' : '' ?>" href="index.php?url=reporte">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Reportes</span>
        </a>

        <a class="nav-link <?= (($_GET['url'] ?? '') === 'existencia') ? 'active' : '' ?>" href="index.php?url=existencia">
            <i class="bi bi-boxes"></i>
            <span>Existencias</span>
        </a>
        <div class="sidebar-section-title">Producción</div>

<a class="nav-link <?= (($_GET['url'] ?? '') === 'receta') ? 'active' : '' ?>" href="index.php?url=receta">
    <i class="bi bi-journal-text"></i>
    <span>Recetas</span>
</a>

<a class="nav-link <?= (($_GET['url'] ?? '') === 'menu') ? 'active' : '' ?>" href="index.php?url=menu">
    <i class="bi bi-card-checklist"></i>
    <span>Menús</span>
</a>
    </nav>

    <div class="sidebar-footer">
        <strong>Sistema de Inventarios</strong><br>
        Gestión de productos, existencias y control operativo.
    </div>
</aside>