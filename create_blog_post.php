<?php
require 'header.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $userId = $_SESSION['user_id'];

    // Handle image upload
    $thumbnailPath = 'uploads/blog/' . basename($_FILES['thumbnail']['name']);
    move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumbnailPath);

    $stmt = $pdo->prepare("INSERT INTO blog_posts (title, content, thumbnail, user_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $content, $thumbnailPath, $userId]);

    header('Location: blog.php');
    exit();
}
?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Create New Blog Post</h2>
    <form method="post" enctype="multipart/form-data" class="shadow p-4 rounded bg-light">
        <div class="form-group">
            <label for="title">Post Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <div class="form-group">
            <label for="content">Content</label>
            <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label for="thumbnail">Thumbnail Image</label>
            <input type="file" class="form-control-file" id="thumbnail" name="thumbnail" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Create Post</button>
    </form>
</div>

<?php
require 'footer.php';
?> 