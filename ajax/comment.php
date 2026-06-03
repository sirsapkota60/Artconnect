<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['artwork_id']) || !isset($_POST['comment'])) {
    die(json_encode(['success' => false]));
}

try {
    $stmt = $pdo->prepare("INSERT INTO comments (user_id, artwork_id, comment) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $_POST['artwork_id'], $_POST['comment']]);
    
    // Get username
    $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $username = $stmt->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'username' => $username,
        'comment' => $_POST['comment']
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} 