<?php
function assignBadge($pdo, $userId, $badge) {
    $stmt = $pdo->prepare("UPDATE users SET badge = ? WHERE id = ?");
    $stmt->execute([$badge, $userId]);
}
?> 