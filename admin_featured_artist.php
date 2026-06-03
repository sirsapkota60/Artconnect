<?php
require 'header.php';

// Ensure the user is an admin
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

require_once 'db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $artistId = $_POST['artist_id'];
    $featuredMonth = date('Y-m-01'); // First day of the current month

    // Insert or update the featured artist for the current month
    $stmt = $pdo->prepare("INSERT INTO featured_artist (artist_id, featured_month) VALUES (?, ?) ON DUPLICATE KEY UPDATE artist_id = ?");
    $stmt->execute([$artistId, $featuredMonth, $artistId]);

    $_SESSION['message'] = "Featured artist updated successfully!";
    header('Location: admin_featured_artist.php');
    exit();
}

// Fetch all artists
$artistsStmt = $pdo->query("SELECT id, username FROM users WHERE user_role = 'artist'");
$artists = $artistsStmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Select Featured Artist of the Month</h2>
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert alert-success'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    ?>
    <form method="post">
        <div class="form-group">
            <label for="artist_id">Select Artist:</label>
            <select class="form-control" id="artist_id" name="artist_id" required>
                <?php foreach ($artists as $artist): ?>
                    <option value="<?php echo $artist['id']; ?>"><?php echo htmlspecialchars($artist['username']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Set Featured Artist</button>
    </form>
</div>

<?php
require 'footer.php';
?> 