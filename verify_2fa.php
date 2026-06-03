<?php
require 'header.php';
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $twoFactorCode = $_POST['two_factor_code'];
    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT two_factor_code FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $storedCode = $stmt->fetchColumn();

    if ($twoFactorCode === $storedCode) {
        // Clear the 2FA code
        $stmt = $pdo->prepare("UPDATE users SET two_factor_code = NULL WHERE id = ?");
        $stmt->execute([$userId]);

        header('Location: dashboard.php');
        exit();
    } else {
        $_SESSION['message'] = "Invalid 2FA code.";
    }
}
?>

<div class="container mt-4">
    <h2>Verify 2FA</h2>
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert alert-warning'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    ?>
    <form method="post" action="verify_2fa.php">
        <div class="form-group">
            <label for="two_factor_code">2FA Code:</label>
            <input type="text" name="two_factor_code" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Verify</button>
    </form>
</div>

<?php
require 'footer.php';
?> 