<?php
require 'header.php';
require_once 'db.php';

$searchQuery = $_GET['query'] ?? '';

// Full-text search for artworks
$artworksStmt = $pdo->prepare("SELECT * FROM artworks WHERE MATCH(title, description) AGAINST(?)");
$artworksStmt->execute([$searchQuery]);
$artworks = $artworksStmt->fetchAll(PDO::FETCH_ASSOC);

// Search users
$usersStmt = $pdo->prepare("SELECT * FROM users WHERE username LIKE ?");
$usersStmt->execute(['%' . $searchQuery . '%']);
$users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);

// Full-text search for blog posts
$blogStmt = $pdo->prepare("SELECT * FROM blog_posts WHERE MATCH(title, content) AGAINST(?)");
$blogStmt->execute([$searchQuery]);
$blogPosts = $blogStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Search Results for "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
    <h3>Artworks</h3>
    <div class="row">
        <?php foreach ($artworks as $artwork): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artwork['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($artwork['title']); ?></h5>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h3>Users</h3>
    <ul class="list-group">
        <?php foreach ($users as $user): ?>
            <li class="list-group-item">
                <a href="profile.php?id=<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['username']); ?></a>
            </li>
        <?php endforeach; ?>
    </ul>

    <h3>Blog Posts</h3>
    <ul class="list-group">
        <?php foreach ($blogPosts as $post): ?>
            <li class="list-group-item">
                <a href="blog_post.php?id=<?php echo $post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php
require 'footer.php';
?> 