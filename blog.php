<?php
require 'header.php';
require_once 'db.php';

// Fetch blog posts
$blogStmt = $pdo->prepare("SELECT * FROM blog_posts ORDER BY created_at DESC");
$blogStmt->execute();
$blogPosts = $blogStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Latest Blog Posts</h2>
    <div class="row">
        <?php foreach ($blogPosts as $post): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo htmlspecialchars($post['thumbnail']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($post['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                        <p class="card-text"><?php echo substr(htmlspecialchars($post['content']), 0, 100); ?>...</p>
                        <a href="blog_post.php?id=<?php echo $post['id']; ?>" class="btn btn-primary">Read More</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
require 'footer.php';
?> 