<?php
require_once __DIR__ . '/../../controllers/auth/AuthController.php';

$controller = new AuthController();
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if (preg_match('#^/auth/register/?$#', $uri)) {
    if ($method === 'POST') {
        $controller->register();
    } else {
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Method Not Allowed']);
    }
    exit;
}

if (preg_match('#^/auth/login/?$#', $uri)) {
    if ($method === 'POST') {
        $controller->login();
    } else {
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Method Not Allowed']);
    }
    exit;
}

if (preg_match('#^/auth/logout/?$#', $uri)) {
    if ($method === 'POST') {
        $controller->logout();
    } else {
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Method Not Allowed']);
    }
    exit;
}

if (preg_match('#^/auth/me/?$#', $uri)) {
    if ($method === 'GET') {
        $controller->me();
    } else {
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Method Not Allowed']);
    }
    exit;
}
