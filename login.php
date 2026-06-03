<?php
// User login page

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';
require 'session_management.php';
require 'activity_logger.php';

// Include OAuth library
require_once 'vendor/autoload.php';

$googleClient = new Google_Client();
$googleClient->setClientId('YOUR_GOOGLE_CLIENT_ID');
$googleClient->setClientSecret('YOUR_GOOGLE_CLIENT_SECRET');
$googleClient->setRedirectUri('YOUR_REDIRECT_URI');
$googleClient->addScope('email');
$googleClient->addScope('profile');

if (isset($_GET['code'])) {
    $token = $googleClient->fetchAccessTokenWithAuthCode($_GET['code']);
    $googleClient->setAccessToken($token);

    $googleService = new Google_Service_Oauth2($googleClient);
    $userData = $googleService->userinfo->get();

    // Check if user exists in the database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$userData->email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // Register new user
        $stmt = $pdo->prepare("INSERT INTO users (username, email, profile_picture) VALUES (?, ?, ?)");
        $stmt->execute([$userData->name, $userData->email, $userData->picture]);
    }

    $_SESSION['user_id'] = $user['id'];
    logActivity($pdo, $user['id'], 'login', 'User logged in successfully.');
    header('Location: dashboard.php');
    exit();
}

$loginUrl = $googleClient->createAuthUrl();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['message'] = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Generate a 2FA code
            $twoFactorCode = rand(100000, 999999);
            $stmt = $pdo->prepare("UPDATE users SET two_factor_code = ? WHERE id = ?");
            $stmt->execute([$twoFactorCode, $user['id']]);

            // Send the 2FA code via email
            mail($user['email'], "Your 2FA Code", "Your 2FA code is: $twoFactorCode");

            $_SESSION['user_id'] = $user['id'];
            logActivity($pdo, $user['id'], 'login', 'User logged in successfully.');
            header('Location: verify_2fa.php');
            exit();
        } else {
            $_SESSION['message'] = "Invalid username or password.";
        }
    }
}

require 'header.php';
?>

<div class="container mt-4">
    <h2>Login</h2>
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert alert-warning'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    ?>
    <a href="<?php echo htmlspecialchars($loginUrl); ?>" class="btn btn-danger">Login with Google</a>
    <form method="post" action="login.php" class="form-signin">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>

<?php
require 'footer.php';
?> 