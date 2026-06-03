<?php
// Fetch unread notifications
if (isset($_SESSION['user_id'])) {
    $notificationStmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = FALSE ORDER BY created_at DESC");
    $notificationStmt->execute([$_SESSION['user_id']]);
    $notifications = $notificationStmt->fetchAll();
} else {
    $notifications = [];
}
?>

<div class="dropdown">
    <button class="btn btn-secondary dropdown-toggle" type="button" id="notificationDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Notifications <span class="badge badge-light"><?php echo count($notifications); ?></span>
    </button>
    <div class="dropdown-menu" aria-labelledby="notificationDropdown">
        <?php if (count($notifications) > 0): ?>
            <?php foreach ($notifications as $notification): ?>
                <a class="dropdown-item" href="#"><?php echo htmlspecialchars($notification['message']); ?></a>
            <?php endforeach; ?>
        <?php else: ?>
            <a class="dropdown-item" href="#">No new notifications</a>
        <?php endif; ?>
    </div>
</div> 