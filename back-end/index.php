<?php
// Main entry point for the Task Manager API

// Enable error logging to a file
ini_set('log_errors', 1);
ini_set('error_log', '/tmp/php-errors.log');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Auth routes (register, login, logout, me)
require_once __DIR__ . '/routes/auth/routes.php';
// Task routes
require_once __DIR__ . '/routes/routes.php';
