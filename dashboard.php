<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle form submission for new collection request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['device_type'], $_POST['device_condition'], $_POST['pickup_address'], $_POST['preferred_date'], $_POST['quantity'], $_POST['service_type'])) {
    $device_type = $_POST['device_type'] ?? '';
    $device_condition = $_POST['device_condition'] ?? '';
    $pickup_address = $_POST['pickup_address'] ?? '';
    $preferred_date = $_POST['preferred_date'] ?? '';
    $quantity = $_POST['quantity'] ?? 1;
    $service_type = $_POST['service_type'] ?? '';
    
    // Validate preferred date
    $today = date('Y-m-d');
    if ($preferred_date <= $today) {
        $error = "Preferred date must be after today's date.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO collection_requests (user_id, device_type, device_condition, pickup_address, preferred_date, quantity, service_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $device_type, $device_condition, $pickup_address, $preferred_date, $quantity, $service_type]);
            $success = "Collection request submitted successfully!";
        } catch (PDOException $e) {
            $error = "Failed to submit request. Please try again.";
        }
    }
}

// Handle cancellation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_request_id'])) {
    $cancel_request_id = $_POST['cancel_request_id'];
    // Check if the request is within 24 hours and belongs to the user
    $stmt = $pdo->prepare("SELECT created_at, status FROM collection_requests WHERE id = ? AND user_id = ?");
    $stmt->execute([$cancel_request_id, $_SESSION['user_id']]);
    $request = $stmt->fetch();
    if ($request) {
        $created_at = strtotime($request['created_at']);
        $can_cancel = (time() - $created_at <= 24 * 60 * 60) && in_array($request['status'], ['pending', 'approved']);
        if ($can_cancel) {
            $stmt = $pdo->prepare("UPDATE collection_requests SET status = 'cancelled' WHERE id = ?");
            $stmt->execute([$cancel_request_id]);
            $success = "Request cancelled successfully!";
        } else {
            $error = "You can only cancel within 24 hours of making the request and if it is still pending or approved.";
        }
    }
}

// Fetch user's collection requests
$stmt = $pdo->prepare("SELECT * FROM collection_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();

// Fetch user details for profile section
$stmt = $pdo->prepare("SELECT username, email, role, created_at FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_profile = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Waste Management</title>
    <link rel="stylesheet" href="stylenew.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 100px auto;
            padding: 2rem;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .welcome-message {
            font-size: 1.5rem;
            color: #2c3e50;
        }

        .request-form {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .cta-button {
            background-color: #3a9172;
            border: 1px solid #3a9172;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        .requests-list {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .request-card {
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .request-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .request-status {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.875rem;
        }

        .status-pending {
            background: #f1c40f;
            color: #fff;
        }

        .status-approved {
            background: #2ecc71;
            color: #fff;
        }

        .status-completed {
            background: #3498db;
            color: #fff;
        }

        .status-rejected {
            background: #e74c3c;
            color: #fff;
        }

        .status-cancelled {
            background: #6c757d;
            color: #fff;
        }

        .success-message {
            color: #27ae60;
            margin-bottom: 1rem;
            padding: 1rem;
            background: #d4edda;
            border-radius: 4px;
        }

        .error-message {
            color: #e74c3c;
            margin-bottom: 1rem;
            padding: 1rem;
            background: #f8d7da;
            border-radius: 4px;
        }

        .service-type {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background: #e8f4f8;
            color: #2980b9;
            border-radius: 4px;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .status-badge.pending {
            background-color: #ffeeba;
            color: #856404;
        }

        .status-badge.approved {
            background-color: #c3e6cb;
            color: #155724;
        }

        .status-badge.completed {
            background-color: #b8daff;
            color: #004085;
        }

        .status-badge.rejected {
            background-color: #f5c6cb;
            color: #721c24;
        }

        .status-badge.cancelled {
            background-color: #6c757d;
            color: #fff;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }

        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #dee2e6;
            background-color: #f8f9fa;
        }

        .table tbody tr:hover {
            background-color: rgba(0,0,0,.075);
        }

        .delete-account-section {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }

        .warning-text {
            color: #dc3545;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .profile-section {
            display: flex;
            align-items: center;
            background: #fff;
            padding: 1.5rem 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }
        .profile-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 2rem;
            overflow: hidden;
        }
        .profile-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .profile-details {
            flex: 1;
        }
        .profile-details h2 {
            margin: 0 0 0.5rem 0;
            font-size: 1.4rem;
            color: #2c3e50;
        }
        .profile-details p {
            margin: 0.2rem 0;
            color: #555;
        }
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="logout.php" class="active">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="dashboard-container">
        <!-- Profile Section -->
        <div class="profile-section">
            <div class="profile-icon">
                <img src="images/default-user.png" alt="User Icon" onerror="this.onerror=null;this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user_profile['username']); ?>&background=3a9172&color=fff&size=80';">
            </div>
            <div class="profile-details">
                <h2><?php echo htmlspecialchars($user_profile['username']); ?></h2>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user_profile['email']); ?></p>
                <p><strong>Role:</strong> <?php echo htmlspecialchars(ucfirst($user_profile['role'])); ?></p>
                <p><strong>Member since:</strong> <?php echo date('F d, Y', strtotime($user_profile['created_at'])); ?></p>
            </div>
        </div>

        <div class="dashboard-header">
            <h1 class="welcome-message">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        </div>

        <?php if (isset($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="request-form">
            <h2>New Collection Request</h2>
            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="service_type">Service Type</label>
                        <select class="form-control" id="service_type" name="service_type" required>
                            <option value="Recycling & Disposal">Recycling & Disposal</option>
                            <option value="Data Cleaning">Data Cleaning</option>
                            <option value="Offloading Assets">Offloading Assets</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="device_type">Device Type</label>
                        <select class="form-control" id="device_type" name="device_type" required>
                            <option value="">Select device type</option>
                            <optgroup label="Electronics">
                                <option value="Laptop">Laptop</option>
                                <option value="Desktop">Desktop</option>
                                <option value="Mobile Phone">Mobile Phone</option>
                                <option value="Tablet">Tablet</option>
                                <option value="Printer">Printer</option>
                            </optgroup>
                            <optgroup label="Home Appliances">
                                <option value="Refrigerator">Refrigerator</option>
                                <option value="Washing Machine">Washing Machine</option>
                                <option value="Air Conditioner">Air Conditioner</option>
                                <option value="Television">Television</option>
                                <option value="Microwave">Microwave</option>
                                <option value="Dishwasher">Dishwasher</option>
                                <option value="Vacuum Cleaner">Vacuum Cleaner</option>
                            </optgroup>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label for="device_condition">Device Condition</label>
                        <textarea class="form-control" id="device_condition" name="device_condition" rows="3"></textarea>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="pickup_address">Pickup Address</label>
                        <textarea id="pickup_address" name="pickup_address" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="preferred_date">Preferred Pickup Date</label>
                        <input type="date" id="preferred_date" name="preferred_date" min="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" required>
                    </div>
                </div>
                <button type="submit" class="cta-button">Submit Request</button>
            </form>
        </div>
    </div>
</body>
</html> 