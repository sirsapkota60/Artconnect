<?php
// Fetch blog post details and comments
$postId = $_GET['id'];
$postStmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$postStmt->execute([$postId]);
$post = $postStmt->fetch(PDO::FETCH_ASSOC);

$commentsStmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND type = 'blog' ORDER BY created_at DESC");
$commentsStmt->execute([$postId]);
$comments = $commentsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2 class="text-center"><?php echo htmlspecialchars($post['title']); ?></h2>
    <img src="<?php echo htmlspecialchars($post['thumbnail']); ?>" alt="Thumbnail" class="img-fluid rounded mb-4">
    <p class="lead"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

    <h3 class="mt-5">Comments</h3>
    <form method="post" action="comment.php" class="mb-4">
        <input type="hidden" name="post_id" value="<?php echo $postId; ?>">
        <input type="hidden" name="type" value="blog">
        <div class="form-group">
            <textarea class="form-control" name="content" rows="3" placeholder="Add a comment..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Comment</button>
    </form>

    <ul class="list-group">
        <?php foreach ($comments as $comment): ?>
            <li class="list-group-item">
                <?php echo htmlspecialchars($comment['content']); ?>
                <span class="text-muted float-right"><?php echo date('Y-m-d H:i', strtotime($comment['created_at'])); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div> 