<?php

require_once __DIR__ . '/../app/core/DB.php';
require_once __DIR__ . '/../app/core/Model.php';

$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'home/index';
$url = explode('/', $url);

$controllerName = !empty($url[0]) ? ucfirst($url[0]) . 'Controller' : 'HomeController';
$method = $url[1] ?? 'index';

$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controlador no encontrado');
}

require_once $controllerFile;

if (!class_exists($controllerName)) {
    die('La clase del controlador no existe');
}

$controller = new $controllerName();

if (!method_exists($controller, $method)) {
    die('Método no encontrado');
}

$controller->$method();