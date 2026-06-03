<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = $_POST['content'];
    $postId = $_POST['post_id'];
    $userId = $_SESSION['user_id'];
    $type = $_POST['type']; // 'artwork' or 'blog'

    $stmt = $pdo->prepare("INSERT INTO comments (content, post_id, user_id, type) VALUES (?, ?, ?, ?)");
    $stmt->execute([$content, $postId, $userId, $type]);

    if ($type === 'blog') {
        header('Location: blog_post.php?id=' . $postId);
    } else {
        header('Location: gallery.php?id=' . $postId);
    }
    exit();
} else {
    echo "Invalid request.";
}
?> 