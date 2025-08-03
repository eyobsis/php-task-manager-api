<?php
require_once __DIR__ . '/../../database/UserDatabase.php';

class User {
    private $pdo;

    public function __construct() {
        $this->pdo = UserDatabase::getInstance()->getConnection();
    }


    public function findByUsername($username) {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE username = :username');
        $stmt->execute(['username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($username, $email, $password) {
        $now = date('c');
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('INSERT INTO users (username, email, password, created_at) VALUES (:username, :email, :password, :created_at)');
        $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $hash,
            'created_at' => $now
        ]);
        return $this->findByEmail($email);
    }

    public function verify($usernameOrEmail, $password) {
        $user = $this->findByUsername($usernameOrEmail);
        if (!$user) {
            $user = $this->findByEmail($usernameOrEmail);
        }
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function findById($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
