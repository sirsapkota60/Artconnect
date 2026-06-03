<?php
require 'header.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO forum_topics (title, user_id) VALUES (?, ?)");
    $stmt->execute([$title, $userId]);

    header('Location: forum.php');
    exit();
}
?>

<div class="container mt-4">
    <h2>Create New Forum Topic</h2>
    <form method="post">
        <div class="form-group">
            <label for="title">Topic Title</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>
        <button type="submit" class="btn btn-primary">Create Topic</button>
    </form>
</div>

<?php
require 'footer.php';
?> 