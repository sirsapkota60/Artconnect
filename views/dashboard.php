<?php
require 'header.php';
require_once 'db.php';

$userId = $_SESSION['user_id'];

// Fetch user statistics
$artworkCountStmt = $pdo->prepare("SELECT COUNT(*) FROM artworks WHERE user_id = ?");
$artworkCountStmt->execute([$userId]);
$artworkCount = $artworkCountStmt->fetchColumn();

$notificationCountStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = FALSE");
$notificationCountStmt->execute([$userId]);
$notificationCount = $notificationCountStmt->fetchColumn();

// Fetch random artworks
$randomArtworksStmt = $pdo->prepare("SELECT * FROM artworks ORDER BY RAND() LIMIT 3");
$randomArtworksStmt->execute();
$randomArtworks = $randomArtworksStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent activities
$activityStmt = $pdo->prepare("SELECT * FROM user_activity WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$activityStmt->execute([$userId]);
$activities = $activityStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Dashboard</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Your Artworks</h5>
                    <p class="card-text"><?php echo $artworkCount; ?> artworks</p>
                    <a href="profile.php" class="btn btn-primary">View Artworks</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Notifications</h5>
                    <p class="card-text"><?php echo $notificationCount; ?> unread notifications</p>
                    <a href="notifications.php" class="btn btn-primary">View Notifications</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Messages</h5>
                    <a href="messages.php" class="btn btn-primary">View Messages</a>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mt-5">Featured Artworks</h3>
    <div class="row">
        <?php foreach ($randomArtworks as $artwork): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artwork['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($artwork['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($artwork['description']); ?></p>
                        <a href="gallery.php?id=<?php echo $artwork['id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h3 class="mt-5">Recent Activities</h3>
    <ul class="list-group">
        <?php foreach ($activities as $activity): ?>
            <li class="list-group-item">
                <strong><?php echo htmlspecialchars($activity['activity_type']); ?>:</strong> <?php echo htmlspecialchars($activity['activity_details']); ?>
                <span class="text-muted float-right"><?php echo date('Y-m-d H:i', strtotime($activity['created_at'])); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php
require 'footer.php';
?> 