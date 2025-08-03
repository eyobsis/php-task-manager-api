<?php
require_once __DIR__ . '/../../models/auth/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register() {
        error_log('Register endpoint hit');
        $data = json_decode(file_get_contents('php://input'), true);
        error_log('Register data: ' . print_r($data, true));
        if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
            error_log('Missing fields in registration');
            $this->jsonResponse(['error' => 'Username, email, and password required'], 400);
            return;
        }
        if ($this->userModel->findByUsername($data['username'])) {
            error_log('Username already exists: ' . $data['username']);
            $this->jsonResponse(['error' => 'Username already exists'], 409);
            return;
        }
        if ($this->userModel->findByEmail($data['email'])) {
            error_log('Email already exists: ' . $data['email']);
            $this->jsonResponse(['error' => 'Email already exists'], 409);
            return;
        }
        $user = $this->userModel->create($data['username'], $data['email'], $data['password']);
        error_log('User created: ' . print_r($user, true));
        $_SESSION['user_id'] = $user['id'];
        $this->jsonResponse(['user' => ['id' => $user['id'], 'username' => $user['username'], 'email' => $user['email']], 'token' => session_id()], 201);
    }

    public function login() {
        error_log('Login endpoint hit');
        $data = json_decode(file_get_contents('php://input'), true);
        error_log('Login data: ' . print_r($data, true));
        if ((empty($data['username']) && empty($data['email'])) || empty($data['password'])) {
            error_log('Missing fields in login');
            $this->jsonResponse(['error' => 'Username/email and password required'], 400);
            return;
        }
        $identifier = !empty($data['username']) ? $data['username'] : $data['email'];
        $user = $this->userModel->verify($identifier, $data['password']);
        if (!$user) {
            error_log('Invalid credentials for: ' . $identifier);
            $this->jsonResponse(['error' => 'Invalid credentials'], 401);
            return;
        }
        error_log('User logged in: ' . print_r($user, true));
        $_SESSION['user_id'] = $user['id'];
        $userResponse = [
            'id' => $user['id'],
            'username' => $user['username'],
        ];
        if (isset($user['email'])) {
            $userResponse['email'] = $user['email'];
        }
        $this->jsonResponse(['user' => $userResponse, 'token' => session_id()]);
    }

    public function logout() {
        session_destroy();
        $this->jsonResponse(['message' => 'Logged out']);
    }

    public function me() {
        // Accept session token from Authorization header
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
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
            return;
        }
        $user = $this->userModel->findById($_SESSION['user_id']);
        if (!$user) {
            $this->jsonResponse(['error' => 'User not found'], 404);
            return;
        }
        $userResponse = [
            'id' => $user['id'],
            'username' => $user['username'],
        ];
        if (isset($user['email'])) {
            $userResponse['email'] = $user['email'];
        }
        $this->jsonResponse($userResponse);
    }

    private function jsonResponse($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
