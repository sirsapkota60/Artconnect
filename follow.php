<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$followerId = $_SESSION['user_id'];
$followedId = $_GET['id'] ?? null;

if ($followedId) {
    // Check if already following
    $stmt = $pdo->prepare("SELECT * FROM follows WHERE follower_id = ? AND followed_id = ?");
    $stmt->execute([$followerId, $followedId]);
    $isFollowing = $stmt->fetch();

    if ($isFollowing) {
        // Unfollow
        $stmt = $pdo->prepare("DELETE FROM follows WHERE follower_id = ? AND followed_id = ?");
        $stmt->execute([$followerId, $followedId]);
    } else {
        // Follow
        $stmt = $pdo->prepare("INSERT INTO follows (follower_id, followed_id) VALUES (?, ?)");
        $stmt->execute([$followerId, $followedId]);
    }
}

header('Location: profile.php?id=' . $followedId);
exit();
?> 