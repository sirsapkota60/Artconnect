<?php
require 'header.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $userId = $_SESSION['user_id'];

    // Handle image upload
    $imagePath = 'uploads/marketplace/' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);

    $stmt = $pdo->prepare("INSERT INTO marketplace_items (title, description, price, image_path, user_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$title, $description, $price, $imagePath, $userId]);

    header('Location: marketplace.php');
    exit();
}
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">List Artwork on Marketplace</h2>
    <form method="post" enctype="multipart/form-data" class="shadow p-4 rounded bg-light">
        <div class="form-group">
            <label for="title">Artwork Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label for="price">Price ($)</label>
            <input type="number" class="form-control" id="price" name="price" required>
        </div>
        <div class="form-group">
            <label for="image">Artwork Image</label>
            <input type="file" class="form-control-file" id="image" name="image" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">List Artwork</button>
    </form>
</div>

<?php
require 'footer.php';
?> 