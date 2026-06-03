<?php
require 'header.php';
require_once 'db.php';

$userId = $_SESSION['user_id'];

// Fetch user artworks
$artworksStmt = $pdo->prepare("SELECT * FROM artworks WHERE user_id = ?");
$artworksStmt->execute([$userId]);
$artworks = $artworksStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Your Artworks</h2>
    <div class="row">
        <?php foreach ($artworks as $artwork): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?php echo htmlspecialchars($artwork['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($artwork['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($artwork['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($artwork['description']); ?></p>
                        <a href="edit_artwork.php?id=<?php echo $artwork['id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="delete_artwork.php?id=<?php echo $artwork['id']; ?>" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
require 'footer.php';
?> 