<?php
session_start();
require_once 'config.php';

$success = $error = '';
$show_form = false;

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if ($user) {
        $show_form = true;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'], $_POST['confirm_password'])) {
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            if ($password !== $confirm_password) {
                $error = 'Passwords do not match.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters.';
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
                $stmt->execute([$hashed, $user['id']]);
                $success = 'Your password has been reset. <a href=\"login.php\">Login here</a>.';
                $show_form = false;
            }
        }
    } else {
        $error = 'Invalid or expired token.';
    }
} else {
    $error = 'Invalid request.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - E-Waste Management</title>
    <link rel="stylesheet" href="stylenew.css">
    <style>
        .container { max-width: 400px; margin: 100px auto; padding: 2rem; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success-message { color: #27ae60; margin-bottom: 1rem; padding: 1rem; background: #d4edda; border-radius: 4px; }
        .error-message { color: #e74c3c; margin-bottom: 1rem; padding: 1rem; background: #f8d7da; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reset Password</h2>
        <?php if ($success): ?><div class="success-message"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="error-message"><?php echo $error; ?></div><?php endif; ?>
        <?php if ($show_form): ?>
        <form method="POST" action="">
            <label for="password">New Password:</label>
            <input type="password" id="password" name="password" required style="width:100%;margin-bottom:1rem;">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required style="width:100%;margin-bottom:1rem;">
            <button type="submit" class="cta-button" style="width:100%;">Reset Password</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html> 