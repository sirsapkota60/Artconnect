<?php
// Check if session is not already started before starting it
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once 'db.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtConnect</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <a class="navbar-brand" href="index.php">ArtConnect</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="upload_artwork.php">Upload Artwork</a></li>
                <li class="nav-item"><a class="nav-link" href="user_search.php">Find Users</a></li>
                <li class="nav-item"><a class="nav-link" href="forum.php">Community Forum</a></li>
                <li class="nav-item"><a class="nav-link" href="tutorials.php">Art Tutorials</a></li>
                <li class="nav-item"><a class="nav-link" href="marketplace.php">Marketplace</a></li>
                <li class="nav-item"><a class="nav-link" href="events.php">Events & Contests</a></li>
                <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <button id="theme-toggle" class="btn btn-secondary">Toggle Dark Mode</button>
                </li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <?php
    // Fetch unread notifications
    if (isset($_SESSION['user_id'])) {
        $notificationStmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? AND is_read = FALSE ORDER BY created_at DESC");
        $notificationStmt->execute([$_SESSION['user_id']]);
        $notifications = $notificationStmt->fetchAll();
    } else {
        $notifications = [];
    }
    ?>

    <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" id="notificationDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Notifications <span class="badge badge-light"><?php echo count($notifications); ?></span>
        </button>
        <div class="dropdown-menu" aria-labelledby="notificationDropdown">
            <?php if (count($notifications) > 0): ?>
                <?php foreach ($notifications as $notification): ?>
                    <a class="dropdown-item" href="#"><?php echo htmlspecialchars($notification['message']); ?></a>
                <?php endforeach; ?>
            <?php else: ?>
                <a class="dropdown-item" href="#">No new notifications</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container" style="margin-top: 80px;">

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check local storage for dark mode preference
            if (localStorage.getItem('darkMode') === 'enabled') {
                document.body.classList.add('dark-mode');
                document.querySelectorAll('.card, .card-header, .btn').forEach(function(element) {
                    element.classList.add('dark-mode');
                });
            }

            var themeToggle = document.getElementById('theme-toggle');
            themeToggle.addEventListener('click', function() {
                document.body.classList.toggle('dark-mode');
                document.querySelectorAll('.card, .card-header, .btn').forEach(function(element) {
                    element.classList.toggle('dark-mode');
                });

                // Save the user's preference in local storage
                if (document.body.classList.contains('dark-mode')) {
                    localStorage.setItem('darkMode', 'enabled');
                } else {
                    localStorage.removeItem('darkMode');
                }
            });
        });
    </script>
</body>
</html> 