<?php
// User registration page

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';
require_once 'controllers/UserController.php';

$userController = new UserController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    if (!empty($username) && !empty($password) && !empty($role)) {
        if ($userController->register($username, $password, $role)) {
            $_SESSION['message'] = "Registration successful! Please log in.";
            header('Location: login.php');
            exit();
        } else {
            $_SESSION['message'] = "Error: Could not register user.";
        }
    } else {
        $_SESSION['message'] = "Please fill in all fields.";
    }
}

require 'header.php';
?>

<div class="container mt-4">
    <h2>Register</h2>
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert alert-warning'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    ?>
    <form method="post" action="register.php" class="form-signin">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="role">Role:</label>
            <select name="role" class="form-control" required>
                <option value="artist">Artist</option>
                <option value="enthusiast">Enthusiast</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
    <p><a href="index.php">Back to Home</a></p>
</div>

<?php
require 'footer.php';
?> 