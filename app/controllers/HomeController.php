<?php

class HomeController
{
    public function index(): void
    {
        $title = 'Dashboard | Restaurante Escuela INTECAP';
        $extraCss = [];
        $extraJs = [];

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/sidebar.php';
        require __DIR__ . '/../views/home/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}