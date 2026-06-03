<?php
require 'header.php';
require_once 'db.php';

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $theme = $_POST['theme'];
    $location = $_POST['location'];
    $website = $_POST['website'];

    $stmt = $pdo->prepare("UPDATE users SET theme = ?, location = ?, website = ? WHERE id = ?");
    $stmt->execute([$theme, $location, $website, $userId]);

    header('Location: profile.php');
    exit();
}

$userStmt = $pdo->prepare("SELECT theme, location, website FROM users WHERE id = ?");
$userStmt->execute([$userId]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Edit Profile</h2>
    <form method="post">
        <div class="form-group">
            <label for="theme">Theme</label>
            <select class="form-control" id="theme" name="theme">
                <option value="default" <?php echo $user['theme'] === 'default' ? 'selected' : ''; ?>>Default</option>
                <option value="dark" <?php echo $user['theme'] === 'dark' ? 'selected' : ''; ?>>Dark</option>
                <option value="light" <?php echo $user['theme'] === 'light' ? 'selected' : ''; ?>>Light</option>
            </select>
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($user['location']); ?>">
        </div>
        <div class="form-group">
            <label for="website">Website</label>
            <input type="url" class="form-control" id="website" name="website" value="<?php echo htmlspecialchars($user['website']); ?>">
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<?php
require 'footer.php';
?> 