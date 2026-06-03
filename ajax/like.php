<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['artwork_id'])) {
    die(json_encode(['success' => false]));
}

try {
    $stmt = $pdo->prepare("SELECT 1 FROM likes WHERE user_id = ? AND artwork_id = ?");
    $stmt->execute([$_SESSION['user_id'], $_POST['artwork_id']]);
    $exists = $stmt->fetchColumn();
    
    if ($exists) {
        // Unlike
        $stmt = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND artwork_id = ?");
        $stmt->execute([$_SESSION['user_id'], $_POST['artwork_id']]);
        echo json_encode(['success' => true, 'liked' => false]);
    } else {
        // Like
        $stmt = $pdo->prepare("INSERT INTO likes (user_id, artwork_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $_POST['artwork_id']]);
        echo json_encode(['success' => true, 'liked' => true]);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} 