<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
// Fetch user details
$stmt = $pdo->prepare("SELECT username, email, role, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_profile = $stmt->fetch(PDO::FETCH_ASSOC);
// Handle profile update
$update_success = null;
$update_error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);
    if (strlen($new_username) < 3) {
        $update_error = 'Username must be at least 3 characters.';
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $update_error = 'Invalid email format.';
    } else {
        // Check if email is taken by another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$new_email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $update_error = 'Email already in use.';
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            $stmt->execute([$new_username, $new_email, $_SESSION['user_id']]);
            $update_success = 'Profile updated successfully!';
            $_SESSION['username'] = $new_username;
            $user_profile['username'] = $new_username;
            $user_profile['email'] = $new_email;
        }
    }
}
// Fetch user requests
$stmt = $pdo->prepare("SELECT * FROM collection_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$user_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - E-Waste Management</title>
    <link rel="stylesheet" href="stylenew.css">
    <style>
        .profile-container { max-width: 600px; margin: 60px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); padding: 2.5rem; }
        .profile-header { display: flex; align-items: center; margin-bottom: 2rem; }
        .profile-icon-large { width: 90px; height: 90px; border-radius: 50%; background: #e0e0e0; overflow: hidden; margin-right: 2rem; display: flex; align-items: center; justify-content: center; }
        .profile-icon-large img { width: 100%; height: 100%; object-fit: cover; }
        .profile-details h2 { margin: 0 0 0.5rem 0; font-size: 1.5rem; color: #2c3e50; }
        .profile-details p { margin: 0.2rem 0; color: #555; }
        .edit-profile-form { margin-bottom: 2rem; }
        .edit-profile-form label { display: block; margin-bottom: 0.3rem; color: #2c3e50; }
        .edit-profile-form input { width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 4px; font-size: 1rem; margin-bottom: 1rem; }
        .edit-profile-form button { background: #3a9172; color: #fff; border: none; padding: 0.7rem 1.5rem; border-radius: 5px; font-size: 1rem; cursor: pointer; }
        .edit-profile-form button:hover { background: #317a5e; }
        .success-message { color: #27ae60; margin-bottom: 1rem; background: #d4edda; padding: 0.7rem; border-radius: 4px; }
        .error-message { color: #e74c3c; margin-bottom: 1rem; background: #f8d7da; padding: 0.7rem; border-radius: 4px; }
        .profile-requests { margin-bottom: 2rem; }
        .profile-requests h3 { font-size: 1.1em; margin-bottom: 0.5em; color: #3a9172; }
        .table-responsive { max-height: 180px; overflow: auto; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 0.5rem; border: 1px solid #eee; font-size: 0.97em; }
        .table th { background: #f8f9fa; }
        .delete-account-toggle { background: none; color: #dc3545; border: none; font-size: 1em; cursor: pointer; margin-top: 1.5em; text-decoration: underline; }
        .delete-account-section { display: none; background: #fff0f0; border: 1px solid #f5c6cb; border-radius: 8px; padding: 1.5em; margin-top: 1em; }
        .delete-account-section.active { display: block; }
        .btn-danger { background-color: #dc3545; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; }
        .btn-danger:hover { background-color: #c82333; }
    </style>
</head>
<body>
    <header class="main-header">
        <nav class="navbar">
            <div class="logo">
                <div class="logo-img"><img src='ee-logo.png' height="55px" onclick="window.location.href='index.php'"></div>
                <h1 style="float: right;" onclick="window.location.href='index.php'">Eco Era</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>

                        <?php if (isset($user_profile['role']) && $user_profile['role'] === 'user'): ?>
                        <li><a href="dashboard.php" class="btn-login">Dashboard</a></li>  
                        <?php endif; ?>

                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-icon-large">
                <img src="images/default-user.png" alt="User Icon" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user_profile['username']); ?>&background=3a9172&color=fff&size=90';">
            </div>
            <div class="profile-details">
                <h2><?php echo htmlspecialchars($user_profile['username']); ?></h2>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user_profile['email']); ?></p>
                <p><strong>Role:</strong> <?php echo htmlspecialchars(ucfirst($user_profile['role'])); ?></p>
                <p><strong>Member since:</strong> <?php echo date('F d, Y', strtotime($user_profile['created_at'])); ?></p>
            </div>
        </div>
        <form class="edit-profile-form" method="POST" action="">
            <h3>Edit Profile</h3>
            <?php if ($update_success): ?><div class="success-message"><?php echo $update_success; ?></div><?php endif; ?>
            <?php if ($update_error): ?><div class="error-message"><?php echo $update_error; ?></div><?php endif; ?>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user_profile['username']); ?>" required minlength="3">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_profile['email']); ?>" required>
            <button type="submit" name="update_profile">Save Changes</button>
        </form>
        <div class="profile-requests">
        <?php if (isset($user_profile['role']) && $user_profile['role'] === 'user'): ?>
            <h3>Your Collection Requests</h3>
            <?php if (empty($user_requests)): ?>
                <p style="color:#888;">No collection requests found.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Device</th>
                                <th>Qty</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($user_requests as $request): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($request['device_type']); ?></td>
                                    <td><?php echo htmlspecialchars($request['quantity']); ?></td>
                                    <td><span class="status-badge status-<?php echo strtolower($request['status']); ?>"><?php echo ucfirst($request['status']); ?></span></td>
                                    <td><?php echo date('M d, Y', strtotime($request['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
        <button class="delete-account-toggle" type="button" onclick="document.getElementById('deleteAccountSection').classList.toggle('active')">Delete Account</button>
        <div id="deleteAccountSection" class="delete-account-section">
            <form method="POST" action="delete_account.php" onsubmit="return confirm('Are you absolutely sure? This cannot be undone. Type DELETE to confirm.') && document.getElementById('delete_confirm').value === 'DELETE';">
                <div class="form-group">
                    <label for="delete_password">Enter your password to confirm</label>
                    <input type="password" class="form-control" id="delete_password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="delete_confirm">Type <b>DELETE</b> to confirm</label>
                    <input type="text" id="delete_confirm" name="delete_confirm" required>
                </div>
                <button type="submit" class="btn-danger">Delete Account</button>
            </form>
        </div>
    </div>
</body>
</html> 