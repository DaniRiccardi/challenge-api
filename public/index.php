<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../src/Config/Database.php';
require_once __DIR__ . '/../src/Models/Product.php';
require_once __DIR__ . '/../src/Controllers/ProductController.php';

$env = parse_ini_file(__DIR__ . '/../.env');

if (!$env || !isset($env['PRECIO_USD'])) {

    http_response_code(500);

    echo json_encode([
        'error' => 'Variable PRECIO_USD no configurada'
    ]);

    exit;
}

$precioDolar = (float) $env['PRECIO_USD'];

$db = Database::connect();

$productModel = new Product($db);

$productController = new ProductController(
    $productModel,
    $precioDolar
);

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

/* Soporte XAMPP y Docker */

/* $basePath = '/challenge-clean-mvc/public';

$route = str_replace($basePath, '', $uri);
$route = rtrim($route, '/');
*/


$basePath = '/challenge-api/public';

$route = str_replace($basePath, '', $uri);
$route = str_replace('/index.php', '', $route);
$route = rtrim($route, '/');







if ($route === '') {
    $route = '/';
}

/* Frontend */

if ($route === '/' && $method === 'GET') {

    header('Content-Type: text/html; charset=UTF-8');

    require __DIR__ . '/index.html';

    exit;
}

/* API Productos */

if ($route === '/productos' && $method === 'GET') {
    $productController->index();
}

if (
    preg_match('#^/productos/(\d+)$#', $route, $matches)
    && $method === 'GET'
) {
    $productController->show($matches[1]);
}

if ($route === '/productos' && $method === 'POST') {
    $productController->store();
}

if (
    preg_match('#^/productos/(\d+)$#', $route, $matches)
    && $method === 'PUT'
) {
    $productController->update($matches[1]);
}

if (
    preg_match('#^/productos/(\d+)$#', $route, $matches)
    && $method === 'DELETE'
) {
    $productController->destroy($matches[1]);
}

/* 404 */

http_response_code(404);

echo json_encode([
    'error' => 'Ruta no encontrada'
]);