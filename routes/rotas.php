<?php
require_once __DIR__ . '/../controller/controller.php';

$method = $_SERVER['REQUEST_METHOD'];
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($method === 'GET' && $url === '/'){
    echo json_encode([
        'message' => 'Api Funcionando'
    ]);
}
if($method === 'GET' && $url === '/catalog'){
    $controller = new Controller();
    $controller->buscar();
    exit;
}
