<?php
require_once __DIR__ . '/../models/Task.php';

class TaskController {
    private $taskModel;

    public function __construct() {
        // The session is now started and managed by the router via require_auth()
        // before any controller methods are called. We can remove session handling from here
        // to avoid conflicts.
        $this->taskModel = new Task();
    }

    public function getAll() {
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
            return;
        }
        $user_id = $_SESSION['user_id'];
        $status = $_GET['status'] ?? null;
        $tasks = $this->taskModel->getAll($user_id, $status);
        $this->jsonResponse($tasks);
    }

    public function getById($id) {
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
            return;
        }
        $user_id = $_SESSION['user_id'];
        $task = $this->taskModel->getById($id, $user_id);
        if ($task) {
            $this->jsonResponse($task);
        } else {
            $this->jsonResponse(['error' => 'Task not found'], 404);
        }
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
            return;
        }
        $user_id = $_SESSION['user_id'];
        $data = json_decode(file_get_contents('php://input'), true);
        if (!isset($data['title']) || empty($data['title'])) {
            $this->jsonResponse(['error' => 'Title is required'], 400);
            return;
        }
        $task = $this->taskModel->create($data, $user_id);
        $this->jsonResponse($task, 201);
    }

    public function update($id) {
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
            return;
        }
        $user_id = $_SESSION['user_id'];
        $data = json_decode(file_get_contents('php://input'), true);
        if (!isset($data['title']) || empty($data['title'])) {
            $this->jsonResponse(['error' => 'Title is required'], 400);
            return;
        }
        $task = $this->taskModel->getById($id, $user_id);
        if (!$task) {
            $this->jsonResponse(['error' => 'Task not found'], 404);
            return;
        }
        $updated = $this->taskModel->update($id, $data, $user_id);
        $this->jsonResponse($updated);
    }

    public function delete($id) {
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['error' => 'Not authenticated'], 401);
            return;
        }
        $user_id = $_SESSION['user_id'];
        $task = $this->taskModel->getById($id, $user_id);
        if (!$task) {
            $this->jsonResponse(['error' => 'Task not found'], 404);
            return;
        }
        $deleted = $this->taskModel->delete($id, $user_id);
        if ($deleted) {
            $this->jsonResponse(['message' => 'Task deleted']);
        } else {
            $this->jsonResponse(['error' => 'Failed to delete task'], 500);
        }
    }

    private function jsonResponse($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
