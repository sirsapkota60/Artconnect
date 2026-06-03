<?php
require 'header.php';
require_once 'db.php';

$searchTerm = $_GET['search'] ?? '';

// Fetch users based on search term
$usersStmt = $pdo->prepare("SELECT * FROM users WHERE username LIKE ?");
$usersStmt->execute(['%' . $searchTerm . '%']);
$users = $usersStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-4">
    <h2>Find Users</h2>
    <form method="get" class="form-inline mb-4">
        <input type="text" name="search" class="form-control mr-2" placeholder="Search users" value="<?php echo htmlspecialchars($searchTerm); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    <ul class="list-group">
        <?php foreach ($users as $user): ?>
            <li class="list-group-item">
                <?php echo htmlspecialchars($user['username']); ?>
                <a href="profile.php?id=<?php echo $user['id']; ?>" class="btn btn-link">View Profile</a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<?php
require 'footer.php';
?> 