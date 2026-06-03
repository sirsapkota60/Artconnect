<?php
require_once 'db.php';

$userId = $_SESSION['user_id'];

// Fetch unread notifications
$notificationsStmt = $pdo->prepare("SELECT COUNT(*) AS unread_count FROM notifications WHERE user_id = ? AND is_read = FALSE");
$notificationsStmt->execute([$userId]);
$unreadCount = $notificationsStmt->fetchColumn();

echo json_encode(['unread_count' => $unreadCount]);
?> 