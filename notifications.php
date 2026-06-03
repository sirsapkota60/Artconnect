<?php
require 'header.php';
require_once 'db.php';

// Fetch notifications for the logged-in user
$userId = $_SESSION['user_id'];
$notificationsStmt = $pdo->prepare("SELECT message, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$notificationsStmt->execute([$userId]);
$notifications = $notificationsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Notifications</h2>
    <ul class="list-group">
        <?php foreach ($notifications as $notification): ?>
            <li class="list-group-item">
                <?php echo htmlspecialchars($notification['message']); ?>
                <span class="text-muted float-right"><?php echo date('Y-m-d H:i', strtotime($notification['created_at'])); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php
require 'footer.php';
?> 