<?php
// Fetch user badge
$badgeStmt = $pdo->prepare("SELECT badge FROM users WHERE id = ?");
$badgeStmt->execute([$userId]);
$badge = $badgeStmt->fetchColumn();
?>

<div class="container mt-4">
    <h2>User Profile</h2>
    <p>Badge: <span class="badge badge-info"><?php echo htmlspecialchars($badge); ?></span></p>
    <!-- Other profile details -->
</div> 