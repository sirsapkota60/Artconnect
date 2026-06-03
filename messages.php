<?php
require 'header.php';
require_once 'db.php';

$userId = $_SESSION['user_id'];

// Fetch messages
$messagesStmt = $pdo->prepare("
    SELECT m.*, u.username AS sender_name
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.receiver_id = ?
    ORDER BY m.created_at DESC
");
$messagesStmt->execute([$userId]);
$messages = $messagesStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Messages</h2>
    <ul class="list-group">
        <?php foreach ($messages as $message): ?>
            <li class="list-group-item">
                <strong><?php echo htmlspecialchars($message['sender_name']); ?>:</strong> <?php echo htmlspecialchars($message['content']); ?>
                <span class="text-muted float-right"><?php echo date('Y-m-d H:i', strtotime($message['created_at'])); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php
require 'footer.php';
?> 