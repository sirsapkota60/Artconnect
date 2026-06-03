<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $insertQuery = "INSERT INTO artworks (user_id, title, description) VALUES (?, ?, ?)";
    $insertStmt = $pdo->prepare($insertQuery);
    $insertStmt->execute([$userId, $title, $description]);
    header("Location: profile.php");
}
?>

<form method="post">
    <input type="text" name="title" placeholder="Artwork Title" required>
    <textarea name="description" placeholder="Artwork Description" required></textarea>
    <button type="submit">Add Artwork</button>
</form> 