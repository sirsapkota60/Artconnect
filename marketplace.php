<?php
require 'header.php';
require_once 'db.php';

// Fetch marketplace items
$itemsStmt = $pdo->prepare("SELECT * FROM marketplace_items ORDER BY created_at DESC");
$itemsStmt->execute();
$items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <div class="filter-sidebar">
                <h5>Filter by Category</h5>
                <ul class="list-group">
                    <li class="list-group-item"><a href="#">Paintings</a></li>
                    <li class="list-group-item"><a href="#">Sculptures</a></li>
                    <li class="list-group-item"><a href="#">Photography</a></li>
                </ul>
            </div>
        </div>
        <div class="col-md-9">
            <h2 class="text-center mb-4">Marketplace</h2>
            <div class="row">
                <?php foreach ($items as $item): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                                <p class="card-text">$<?php echo htmlspecialchars($item['price']); ?></p>
                                <a href="marketplace_item.php?id=<?php echo $item['id']; ?>" class="btn btn-primary">View Item</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php
require 'footer.php';
?> 