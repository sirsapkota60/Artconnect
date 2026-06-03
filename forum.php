<?php
require 'header.php';
require_once 'db.php';

// Fetch forum topics
$topicsStmt = $pdo->prepare("SELECT * FROM forum_topics ORDER BY created_at DESC");
$topicsStmt->execute();
$topics = $topicsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Community Forum</h2>
    <div class="row">
        <?php foreach ($topics as $topic): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($topic['title']); ?></h5>
                        <p class="card-text">Started by <?php echo htmlspecialchars($topic['username']); ?></p>
                        <a href="forum_topic.php?id=<?php echo $topic['id']; ?>" class="btn btn-primary">Join Discussion</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <a href="create_topic.php" class="btn btn-primary mt-3">Create New Topic</a>
</div>

<?php
require 'footer.php';
?> 