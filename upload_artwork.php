<?php
// Artwork upload page

require 'header.php';

// Ensure the user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'db.php';
require_once 'controllers/ArtworkController.php';

// Ensure $pdo is correctly passed to the controller
$artworkController = new ArtworkController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $tags = $_POST['tags'];
    $imagePath = ''; // Assume you handle file uploads and set this path

    // Handle file upload
    if (isset($_FILES['artwork_image'])) {
        $uploadDir = 'uploads/artworks/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $uploadFile = $uploadDir . basename($_FILES['artwork_image']['name']);
        if (move_uploaded_file($_FILES['artwork_image']['tmp_name'], $uploadFile)) {
            $imagePath = $uploadFile;
        }
    }

    // Insert artwork into the database
    $stmt = $pdo->prepare("INSERT INTO artworks (user_id, title, description, image_path, category, tags) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $title, $description, $imagePath, $category, $tags]);

    // After successful artwork upload
    $xpGain = 10; // XP for uploading an artwork
    $stmt = $pdo->prepare("UPDATE users SET xp = xp + ? WHERE id = ?");
    $stmt->execute([$xpGain, $_SESSION['user_id']]);

    $_SESSION['message'] = "Artwork uploaded successfully!";
    header('Location: upload_artwork.php');
    exit();
}
?>

<div class="container mt-4">
    <h2>Upload New Artwork</h2>
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert alert-success'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    ?>
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Title:</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="artwork_image">Artwork Image:</label>
            <input type="file" class="form-control-file" id="artwork_image" name="artwork_image" required>
        </div>
        <div class="form-group">
            <label for="category">Category:</label>
            <input type="text" name="category" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="tags">Tags (comma-separated):</label>
            <input type="text" name="tags" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Upload Artwork</button>
    </form>
</div>

<?php
require 'footer.php';
?> 