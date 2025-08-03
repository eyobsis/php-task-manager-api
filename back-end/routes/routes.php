<?php
require_once __DIR__ . '/../controllers/TaskController.php';
require_once __DIR__ . '/../utils/auth.php';

$controller = new TaskController();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];


// All /tasks endpoints require authentication
if (preg_match('#^/tasks/?$#', $uri)) {
    require_auth();
    if ($method === 'GET') {
        $controller->getAll();
    } elseif ($method === 'POST') {
        $controller->create();
    } else {
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Method Not Allowed']);
    }
    exit;
}

if (preg_match('#^/tasks/(\d+)/?$#', $uri, $matches)) {
    require_auth();
    $id = (int)$matches[1];
    if ($method === 'GET') {
        $controller->getById($id);
    } elseif ($method === 'PUT') {
        $controller->update($id);
    } elseif ($method === 'DELETE') {
        $controller->delete($id);
    } else {
        http_response_code(405);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Method Not Allowed']);
    }
    exit;
}

http_response_code(404);
header('Content-Type: application/json');
echo json_encode(['error' => 'Not Found']);
