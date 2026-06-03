<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';
require_once 'controllers/UserController.php';
require 'activity_logger.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id'])) {
    $artworkId = $_GET['id'];
    $userId = $_SESSION['user_id'];

    // Check if the user has already liked the artwork
    $stmt = $pdo->prepare("SELECT * FROM likes WHERE user_id = ? AND artwork_id = ?");
    $stmt->execute([$userId, $artworkId]);
    $like = $stmt->fetch();

    if (!$like) {
        // Insert a new like
        $stmt = $pdo->prepare("INSERT INTO likes (user_id, artwork_id) VALUES (?, ?)");
        $stmt->execute([$userId, $artworkId]);

        // Log the activity
        logActivity($pdo, $userId, 'like', "Liked artwork ID: $artworkId");

        // After inserting a like
        $artworkOwnerStmt = $pdo->prepare("SELECT user_id FROM artworks WHERE id = ?");
        $artworkOwnerStmt->execute([$artworkId]);
        $artworkOwner = $artworkOwnerStmt->fetchColumn();

        if ($artworkOwner) {
            $userController = new UserController($pdo);
            $userController->addNotification($artworkOwner, "Your artwork received a new like!");

            // After a like is added
            $xpGain = 5; // XP for receiving a like
            $stmt = $pdo->prepare("UPDATE users SET xp = xp + ? WHERE id = ?");
            $stmt->execute([$xpGain, $artworkOwner]);
        }
    }

    // Redirect back to the gallery
    header('Location: gallery.php');
    exit();
} else {
    echo "Invalid request.";
}
?> 