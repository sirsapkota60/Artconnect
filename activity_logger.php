<?php
function logActivity($pdo, $userId, $activityType, $activityDetails) {
    $stmt = $pdo->prepare("INSERT INTO user_activity (user_id, activity_type, activity_details) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $activityType, $activityDetails]);
}
?> 