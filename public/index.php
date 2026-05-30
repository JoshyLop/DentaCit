<?php

declare(strict_types=1);

$autoloadFile = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoloadFile)) {
    require $autoloadFile;
}

require __DIR__ . '/../config/database.php';

// Front Controller MVC
// URL esperada: index.php?url=controller/method/param...

$url = $_GET['url'] ?? '';
$url = trim((string)$url, '/');

$segments = $url === '' ? [] : explode('/', $url);

$controllerSegment = $segments[0] ?? 'patient';
$methodSegment = $segments[1] ?? 'index';

$controllerName = ucfirst(strtolower($controllerSegment));
$methodName = strtolower((string)$methodSegment);

$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . 'Controller.php';

if (!file_exists($controllerFile)) {

    http_response_code(404);
    echo '404 - Controlador no encontrado';
    exit;
}

require $controllerFile;

$className = $controllerName . 'Controller';

if (!class_exists($className)) {
    http_response_code(500);
    echo '500 - Clase de controlador no existe: ' . $className;
    exit;
}


$controller = new $className();

if (!method_exists($controller, $methodName)) {
    http_response_code(404);
    echo '404 - Método no encontrado';
    exit;
}

// params: segmentos desde el tercero en adelante
$params = array_slice($segments, 2);

$controller->{$methodName}(...$params);

