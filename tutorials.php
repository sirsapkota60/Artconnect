<?php
require 'header.php';
require_once 'db.php';

// Fetch tutorials
$tutorialsStmt = $pdo->prepare("SELECT * FROM tutorials ORDER BY created_at DESC");
$tutorialsStmt->execute();
$tutorials = $tutorialsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Art Tutorials</h2>
    <div class="row">
        <?php foreach ($tutorials as $tutorial): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo htmlspecialchars($tutorial['thumbnail']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($tutorial['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($tutorial['title']); ?></h5>
                        <p class="card-text"><?php echo substr(htmlspecialchars($tutorial['description']), 0, 100); ?>...</p>
                        <a href="tutorial.php?id=<?php echo $tutorial['id']; ?>" class="btn btn-primary">View Tutorial</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
require 'footer.php';
?> 