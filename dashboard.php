<?php
// Dashboard page

// Include database connection
require 'db.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch user statistics
$userId = $_SESSION['user_id'];
$artworkCountStmt = $pdo->prepare("SELECT COUNT(*) FROM artworks WHERE user_id = ?");
$artworkCountStmt->execute([$userId]);
$artworkCount = $artworkCountStmt->fetchColumn();

$likeCountStmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE artwork_id IN (SELECT id FROM artworks WHERE user_id = ?)");
$likeCountStmt->execute([$userId]);
$likeCount = $likeCountStmt->fetchColumn();

$followersCountStmt = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE followed_id = ?");
$followersCountStmt->execute([$userId]);
$followersCount = $followersCountStmt->fetchColumn();

// Fetch views and engagement rates
$viewsStmt = $pdo->prepare("SELECT SUM(views) FROM artworks WHERE user_id = ?");
$viewsStmt->execute([$userId]);
$totalViews = $viewsStmt->fetchColumn();

$engagementRate = $likeCount > 0 ? ($likeCount / $totalViews) * 100 : 0;

// Fetch recent activities
$recentArtworksStmt = $pdo->prepare("SELECT title, image_path FROM artworks WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$recentArtworksStmt->execute([$userId]);
$recentArtworks = $recentArtworksStmt->fetchAll();

// Fetch featured artworks
$featuredArtworksStmt = $pdo->prepare("
    SELECT artworks.title, artworks.image_path, COUNT(likes.id) AS like_count
    FROM artworks
    LEFT JOIN likes ON artworks.id = likes.artwork_id
    GROUP BY artworks.id
    ORDER BY like_count DESC
    LIMIT 3
");
$featuredArtworksStmt->execute();
$featuredArtworks = $featuredArtworksStmt->fetchAll();

// Fetch the featured artist for the current month
$featuredMonth = date('Y-m-01');
$featuredArtistStmt = $pdo->prepare("
    SELECT users.username, users.profile_picture
    FROM featured_artist
    JOIN users ON featured_artist.artist_id = users.id
    WHERE featured_artist.featured_month = ?
");
$featuredArtistStmt->execute([$featuredMonth]);
$featuredArtist = $featuredArtistStmt->fetch();

// Fetch user XP
$userXpStmt = $pdo->prepare("SELECT xp FROM users WHERE id = ?");
$userXpStmt->execute([$userId]);
$userXp = $userXpStmt->fetchColumn();

// Calculate user level
$userLevel = floor($userXp / 100);

// Fetch recent comments
$commentsStmt = $pdo->prepare("
    SELECT comments.content, comments.created_at, artworks.title
    FROM comments
    JOIN artworks ON comments.artwork_id = artworks.id
    WHERE artworks.user_id = ?
    ORDER BY comments.created_at DESC LIMIT 5
");
$commentsStmt->execute([$userId]);
$recentComments = $commentsStmt->fetchAll();

// Fetch recommended artworks
$recommendedStmt = $pdo->prepare("
    SELECT title, image_path FROM artworks
    WHERE user_id != ? AND category IN (SELECT category FROM artworks WHERE user_id = ?)
    ORDER BY RAND() LIMIT 3
");
$recommendedStmt->execute([$userId, $userId]);
$recommendedArtworks = $recommendedStmt->fetchAll();

$notificationCountStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = FALSE");
$notificationCountStmt->execute([$userId]);
$notificationCount = $notificationCountStmt->fetchColumn();

require 'header.php';

// Fetch user's artworks from the database
$query = "SELECT * FROM artworks WHERE user_id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$userId]);
$artworks = $stmt->fetchAll();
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
</div>

<div class="container mt-4">
    <h2 class="text-center mb-4">Dashboard</h2>
    <?php if ($featuredArtist): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-body text-center">
                <h3>Featured Artist of the Month</h3>
                <img src="<?php echo htmlspecialchars($featuredArtist['profile_picture']); ?>" alt="Profile Picture" class="img-thumbnail mb-3" width="150">
                <h4><?php echo htmlspecialchars($featuredArtist['username']); ?></h4>
                <a href="profile.php?id=<?php echo $featuredArtist['id']; ?>" class="btn btn-info">View Profile</a>
            </div>
        </div>
    <?php endif; ?>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Your XP</h5>
                    <p class="card-text">XP: <?php echo $userXp; ?></p>
                    <p class="card-text">Level: <?php echo $userLevel; ?></p>
                </div>
            </div>
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Views</h5>
                    <p class="card-text">Your artworks have been viewed <strong><?php echo $totalViews; ?></strong> times.</p>
                </div>
            </div>
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Engagement Rate</h5>
                    <p class="card-text">Engagement Rate: <strong><?php echo number_format($engagementRate, 2); ?>%</strong></p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">Recent Artworks</div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($recentArtworks as $artwork): ?>
                            <div class="col-md-4">
                                <div class="card mb-4 shadow-sm">
                                    <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artwork['title']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($artwork['title']); ?></h5>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Featured Artworks</div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($featuredArtworks as $artwork): ?>
                            <div class="col-md-4">
                                <div class="card mb-4 shadow-sm">
                                    <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artwork['title']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($artwork['title']); ?></h5>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Recommended for You</div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($recommendedArtworks as $artwork): ?>
                            <div class="col-md-4">
                                <div class="card mb-4 shadow-sm">
                                    <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artwork['title']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($artwork['title']); ?></h5>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Your Artworks</div>
                <div class="card-body">
                    <a href="add_artwork.php" class="btn btn-success mb-3">Add New Artwork</a>
                    <?php if (count($artworks) > 0): ?>
                        <div class="artwork-list">
                            <?php foreach ($artworks as $artwork): ?>
                                <div class="artwork-item">
                                    <h3><?php echo htmlspecialchars($artwork['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($artwork['description']); ?></p>
                                    <a href="edit_artwork.php?id=<?php echo $artwork['id']; ?>" class="btn btn-primary">Edit</a>
                                    <a href="delete_artwork.php?id=<?php echo $artwork['id']; ?>" class="btn btn-danger">Delete</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p>No artworks found. <a href="add_artwork.php">Add your first artwork</a>.</p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">Recent Comments</div>
                <div class="card-body">
                    <ul class="list-group">
                        <?php foreach ($recentComments as $comment): ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($comment['title']); ?>:</strong> <?php echo htmlspecialchars($comment['content']); ?>
                                <span class="text-muted float-right"><?php echo date('Y-m-d H:i', strtotime($comment['created_at'])); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var artworkImages = document.querySelectorAll('.artwork-image');
        
        artworkImages.forEach(function(image) {
            image.addEventListener('mouseover', function() {
                var url = this.getAttribute('data-url');
                window.location.href = url;
            });
        });
    });
</script>

<?php
require 'footer.php';
?> 