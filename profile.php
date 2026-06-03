<?php
// User profile page

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch user information
$userId = $_GET['id'] ?? $_SESSION['user_id'];
$userStmt = $pdo->prepare("SELECT username, profile_picture, bio, social_links FROM users WHERE id = ?");
$userStmt->execute([$userId]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User not found.";
    exit();
}

$socialLinks = json_decode($user['social_links'], true);

// Fetch user's artworks from the database
$userId = $_SESSION['user_id'];
$query = "SELECT * FROM artworks WHERE user_id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$userId]);
$artworks = $stmt->fetchAll();

// Fetch user XP
$userXpStmt = $pdo->prepare("SELECT xp FROM users WHERE id = ?");
$userXpStmt->execute([$userId]);
$userXp = $userXpStmt->fetchColumn();

// Calculate user level
$userLevel = floor($userXp / 100); // Example: 100 XP per level

// Fetch recent activities
$activitiesStmt = $pdo->prepare("
    SELECT 'artwork' AS type, title AS content, created_at FROM artworks WHERE user_id = ?
    UNION ALL
    SELECT 'like' AS type, CONCAT('Liked artwork: ', (SELECT title FROM artworks WHERE id = likes.artwork_id)) AS content, created_at FROM likes WHERE user_id = ?
    ORDER BY created_at DESC LIMIT 10
");
$activitiesStmt->execute([$userId, $userId]);
$activities = $activitiesStmt->fetchAll();

// Fetch user bio and social links
$bio = $user['bio'] ?? '';

// Fetch followers and following counts
$followersCountStmt = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE followed_id = ?");
$followersCountStmt->execute([$userId]);
$followersCount = $followersCountStmt->fetchColumn();

$followingCountStmt = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE follower_id = ?");
$followingCountStmt->execute([$userId]);
$followingCount = $followingCountStmt->fetchColumn();

// Check if the current user is following the profile user
$isFollowingStmt = $pdo->prepare("SELECT 1 FROM follows WHERE follower_id = ? AND followed_id = ?");
$isFollowingStmt->execute([$_SESSION['user_id'], $userId]);
$isFollowing = $isFollowingStmt->fetchColumn();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['profile_picture'])) {
    $uploadDir = 'uploads/profile_pictures/';
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploadFile = $uploadDir . basename($_FILES['profile_picture']['name']);
    
    if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $uploadFile)) {
        $stmt = $pdo->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
        $stmt->execute([$uploadFile, $userId]);
        
        $user['profile_picture'] = $uploadFile;
        
        $_SESSION['message'] = "Profile picture updated successfully!";
        header('Location: profile.php');
        exit();
    } else {
        $_SESSION['message'] = "Failed to upload profile picture.";
    }
}

// Example badges
$badges = [
    'First Upload' => count($artworks) > 0,
    '100 Likes' => count($activities) >= 100,
    'Level 5' => $userLevel >= 5,
];

// Fetch user activity
$activityStmt = $pdo->prepare("
    SELECT 'post' AS type, title, created_at FROM blog_posts WHERE user_id = ?
    UNION
    SELECT 'comment' AS type, content, created_at FROM comments WHERE user_id = ?
    ORDER BY created_at DESC
");
$activityStmt->execute([$userId, $userId]);
$activities = $activityStmt->fetchAll(PDO::FETCH_ASSOC);

require 'header.php';
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <img src="<?php echo htmlspecialchars($user['profile_picture']); ?>" class="img-thumbnail" alt="Profile Picture">
        </div>
        <div class="col-md-8">
            <h2><?php echo htmlspecialchars($user['username']); ?></h2>
            <p><?php echo htmlspecialchars($user['bio']); ?></p>
            <h5>Social Links</h5>
            <ul>
                <?php foreach ($socialLinks as $platform => $link): ?>
                    <li><a href="<?php echo htmlspecialchars($link); ?>" target="_blank"><?php echo ucfirst($platform); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
    <h3>Your Artworks</h3>
    <a href="add_artwork.php" class="btn btn-success mb-3">Add New Artwork</a>
    <?php if (count($artworks) > 0): ?>
        <div class="row">
            <?php foreach ($artworks as $artwork): ?>
                <div class="col-md-4">
                    <div class="card mb-4 shadow-sm">
                        <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artwork['title']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($artwork['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($artwork['description']); ?></p>
                            <a href="edit_artwork.php?id=<?php echo $artwork['id']; ?>" class="btn btn-primary">Edit</a>
                            <a href="delete_artwork.php?id=<?php echo $artwork['id']; ?>" class="btn btn-danger">Delete</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No artworks found. <a href="add_artwork.php">Add your first artwork</a>.</p>
    <?php endif; ?>
    <p>XP: <?php echo $userXp; ?></p>
    <p>Level: <?php echo $userLevel; ?></p>
    <h3>Recent Activities</h3>
    <ul class="list-group">
        <?php foreach ($activities as $activity): ?>
            <li class="list-group-item">
                <strong><?php echo ucfirst($activity['type']); ?>:</strong> <?php echo htmlspecialchars($activity['content']); ?>
                <span class="text-muted float-right"><?php echo date('Y-m-d H:i', strtotime($activity['created_at'])); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
    <h3>Achievements</h3>
    <?php foreach ($badges as $badge => $earned): ?>
        <?php if ($earned): ?>
            <span class="badge badge-success"><?php echo $badge; ?></span>
        <?php endif; ?>
    <?php endforeach; ?>
    <p><strong>Followers:</strong> <?php echo $followersCount; ?></p>
    <p><strong>Following:</strong> <?php echo $followingCount; ?></p>
    <form method="post" action="follow.php?id=<?php echo $userId; ?>">
        <button type="submit" class="btn btn-<?php echo $isFollowing ? 'danger' : 'success'; ?>">
            <?php echo $isFollowing ? 'Unfollow' : 'Follow'; ?>
        </button>
    </form>
    <h2>User Activity</h2>
    <ul class="list-group">
        <?php foreach ($activities as $activity): ?>
            <li class="list-group-item">
                <strong><?php echo ucfirst($activity['type']); ?>:</strong> <?php echo htmlspecialchars($activity['title'] ?? $activity['content']); ?>
                <span class="text-muted float-right"><?php echo date('Y-m-d H:i', strtotime($activity['created_at'])); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var profilePictureInput = document.getElementById('profilePictureInput');
        var profilePicturePreview = document.getElementById('profilePicturePreview');
        
        profilePictureInput.addEventListener('change', function() {
            var file = this.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    profilePicturePreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
                
                var fileName = file.name;
                var nextSibling = this.nextElementSibling;
                nextSibling.innerText = fileName;
            }
        });
    });
</script>

<?php
require 'footer.php';
?> 