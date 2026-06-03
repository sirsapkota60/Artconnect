<?php
// Fetch artwork details
$artworkId = $_GET['id'];
$query = "SELECT * FROM artworks WHERE id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$artworkId]);
$artwork = $stmt->fetch();

// Update artwork details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $updateQuery = "UPDATE artworks SET title = ?, description = ? WHERE id = ?";
    $updateStmt = $pdo->prepare($updateQuery);
    $updateStmt->execute([$title, $description, $artworkId]);
    header("Location: profile.php");
}
?>

<form method="post">
    <input type="text" name="title" value="<?php echo htmlspecialchars($artwork['title']); ?>" required>
    <textarea name="description" required><?php echo htmlspecialchars($artwork['description']); ?></textarea>
    <button type="submit">Save Changes</button>
</form> 