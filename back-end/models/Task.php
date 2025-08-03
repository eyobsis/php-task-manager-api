<?php
require_once __DIR__ . '/../database/Database.php';

class Task {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAll($user_id, $status = null) {
        if ($status) {
            $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE user_id = :user_id AND status = :status ORDER BY created_at DESC');
            $stmt->execute(['user_id' => $user_id, 'status' => $status]);
        } else {
            $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE user_id = :user_id ORDER BY created_at DESC');
            $stmt->execute(['user_id' => $user_id]);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id, $user_id) {
        $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data, $user_id) {
        $now = date('c');
        $stmt = $this->pdo->prepare('INSERT INTO tasks (user_id, title, description, status, created_at, updated_at) VALUES (:user_id, :title, :description, :status, :created_at, :updated_at)');
        $stmt->execute([
            'user_id' => $user_id,
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'] ?? 'pending',
            'created_at' => $now,
            'updated_at' => $now
        ]);
        return $this->getById($this->pdo->lastInsertId(), $user_id);
    }

    public function update($id, $data, $user_id) {
        $now = date('c');
        $stmt = $this->pdo->prepare('UPDATE tasks SET title = :title, description = :description, status = :status, updated_at = :updated_at WHERE id = :id AND user_id = :user_id');
        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'status' => $data['status'] ?? 'pending',
            'updated_at' => $now,
            'id' => $id,
            'user_id' => $user_id
        ]);
        return $this->getById($id, $user_id);
    }
    public function delete($id, $user_id) {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :user_id');
        $stmt->execute(['id' => $id, 'user_id' => $user_id]);
        return $stmt->rowCount() > 0;
    }
}
