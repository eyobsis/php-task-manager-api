<?php
// Simple session-based auth check for protected endpoints
function require_auth() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    // Accept session token from Authorization header (Bearer <token>)
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    if (isset($headers['Authorization'])) {
        $parts = explode(' ', $headers['Authorization']);
        if (count($parts) === 2 && strtolower($parts[0]) === 'bearer') {
            $token = $parts[1];
            if (session_id() !== $token) {
                session_write_close();
                session_id($token);
                session_start();
            }
        }
    }
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Not authenticated']);
        exit;
    }
}
