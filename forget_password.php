<?php
session_start();
require_once 'config.php';
require_once 'mail_config.php';
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = $_POST['email'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user) {
        // Generate token and expiry
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
        $stmt->execute([$token, $expiry, $user['id']]);
        // Send email
        $reset_link = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=$token";
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;
            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body = "<p>Click the link below to reset your password:</p><p><a href='$reset_link'>$reset_link</a></p><p>This link will expire in 1 hour.</p>";
            $mail->AltBody = "Reset your password: $reset_link (expires in 1 hour)";
            $mail->send();
            $success = 'A password reset link has been sent to your email.';
        } catch (Exception $e) {
            $error = 'Failed to send reset email. Please try again later.';
        }
    } else {
        $error = 'No account found with that email address.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - E-Waste Management</title>
    <link rel="stylesheet" href="stylenew.css">
    <style>
        .container { max-width: 400px; margin: 100px auto; padding: 2rem; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success-message { color: #27ae60; margin-bottom: 1rem; padding: 1rem; background: #d4edda; border-radius: 4px; }
        .error-message { color: #e74c3c; margin-bottom: 1rem; padding: 1rem; background: #f8d7da; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        <?php if ($success): ?><div class="success-message"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="error-message"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST" action="">
            <label for="email">Enter your email address:</label>
            <input type="email" id="email" name="email" required style="width:100%;margin-bottom:1rem;">
            <button type="submit" class="cta-button" style="width:100%;">Send Reset Link</button>
        </form>
        <div style="margin-top:1rem;"><a href="login.php">Back to Login</a></div>
    </div>
</body>
</html> 