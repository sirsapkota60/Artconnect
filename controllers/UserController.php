<?php

require_once 'models/User.php';

class UserController {
    private $userModel;
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
    }

    public function register($username, $password, $role) {
        return $this->userModel->createUser($username, $password, $role);
    }

    public function getUserProfile($id) {
        return $this->userModel->getUserById($id);
    }

    public function addNotification($userId, $message) {
        $stmt = $this->pdo->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        return $stmt->execute([$userId, $message]);
    }
} 