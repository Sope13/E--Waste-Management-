<?php
session_start();
require_once 'config.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle status updates with email notification
// if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_id']) && isset($_POST['status'])) {
//     $request_id = $_POST['request_id'];
//     $status = $_POST['status'];
//     $email_message = $_POST['email_message'] ?? '';
    
//     try {
//         $stmt = $pdo->prepare("UPDATE collection_requests SET status = ? WHERE id = ?");
//         $stmt->execute([$status, $request_id]);
        
//         // Get user email for notification
//         $stmt = $pdo->prepare("SELECT u.email, cr.device_type, cr.service_type 
//                               FROM collection_requests cr 
//                               JOIN users u ON cr.user_id = u.id 
//                               WHERE cr.id = ?");
//         $stmt->execute([$request_id]);
//         $request_info = $stmt->fetch();
        
//         // Send email notification
//         if ($request_info) {
//             $to = $request_info['email'];
//             $subject = "E-Waste Collection Request Update";
//             $message = "Dear User,\n\n";
//             $message .= "Your e-waste collection request for {$request_info['device_type']} ({$request_info['service_type']}) has been {$status}.\n\n";
//             if (!empty($email_message)) {
//                 $message .= "Additional Information: {$email_message}\n\n";
//             }
//             $message .= "Thank you for using our service.\n\nBest regards,\nE-Waste Management Team";
//             $headers = "From: ecoera@ewastemanagement.com";
//            mail($to, $subject, $message, $headers);
//         }
        
//         $success = "Status updated and notification sent successfully!";
//     } catch (PDOException $e) {
//         $error = "Failed to update status. Please try again.";
//     }
// }

// Fetch analytics data
$analytics = [
    'total_requests' => $pdo->query("SELECT COUNT(*) FROM collection_requests")->fetchColumn(),
    'pending_requests' => $pdo->query("SELECT COUNT(*) FROM collection_requests WHERE status = 'pending'")->fetchColumn(),
    'completed_requests' => $pdo->query("SELECT COUNT(*) FROM collection_requests WHERE status = 'completed'")->fetchColumn(),
    'total_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
];

// Get device type distribution
$device_types = $pdo->query("SELECT device_type, COUNT(*) as count 
                            FROM collection_requests 
                            GROUP BY device_type")->fetchAll();

// Get service type distribution
$service_types = $pdo->query("SELECT service_type, COUNT(*) as count 
                             FROM collection_requests 
                             GROUP BY service_type")->fetchAll();

// Get monthly request trends
$monthly_trends = $pdo->query("SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
                              FROM collection_requests 
                              GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
                              ORDER BY month DESC 
                              LIMIT 12")->fetchAll();

// Fetch all collection requests
$stmt = $pdo->query("SELECT cr.*, u.username, u.email 
                     FROM collection_requests cr 
                     JOIN users u ON cr.user_id = u.id 
                     ORDER BY cr.created_at DESC");
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - E-Waste Management</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Global Styles */
        :root {
            --primary-color: #3a9172;
            --secondary-color: #3a9172;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
            --text-color: #333;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            line-height: 1.6;
            color: var(--text-color);
        }

        /* Header Styles */
        .main-header {
            background-color: var(--white);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logo-img {
            float: left;
        }

        .logo h1 {
            color: var(--primary-color);
            font-size: 1.5rem;
            float: right;
            padding-top: 13px;
            padding-left: 25px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            align-items: center;
        }

        .nav-links li {
            margin-left: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        .btn-login, .btn-logout {
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        .btn-login {
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
        }

        .btn-logout {
            color: var(--white);
            border: 1px solid var(--primary-color);
            /* margin-left: 0.1rem; */
        }

        .admin-container {
            max-width: 1200px;
            margin: 100px auto;
            padding: 2rem;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .requests-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .requests-table th,
        .requests-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .requests-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        .requests-table tr:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.875rem;
            font-weight: 500;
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

        .service-type {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background: #e8f4f8;
            color: #2980b9;
            border-radius: 4px;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .status-select {
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.875rem;
        }

        .update-btn {
            padding: 0.5rem 1rem;
            background: #3498db;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.875rem;
        }

        .update-btn:hover {
            background: #2980b9;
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

        .user-info {
            margin-bottom: 0.5rem;
        }

        .user-info small {
            color: #666;
        }

        .request-details {
            margin-top: 0.5rem;
        }

        .request-details p {
            margin: 0.25rem 0;
            font-size: 0.875rem;
        }

        .request-details strong {
            color: #2c3e50;
        }

        .analytics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .analytics-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .analytics-card h3 {
            margin: 0 0 1rem 0;
            color: #2c3e50;
            font-size: 1.1rem;
        }

        .analytics-card .number {
            font-size: 2rem;
            font-weight: 600;
            color: #3498db;
        }

        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: #fff;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .email-message {
            width: 100%;
            padding: 0.5rem;
            margin-top: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.875rem;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #fff;
            padding: 2rem;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
        }

        .close-modal {
            float: right;
            cursor: pointer;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

<!-- Header Section -->
<header class="main-header">
        <nav class="navbar">
        <div class="logo">
                <div class="logo-img"><img src='ee-logo.png' height="55px"></div>
                <h1 style="float: right;">Eco Era</h1>
            </div>
            <ul class="nav-links">
                 <li><a href="index.php" class="active">Home</a></li> 
                <li><a href="logout.php" class="btn-logout">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Admin Dashboard</h1>
        </div>

        <?php if (isset($success)): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Analytics Overview -->
        <div class="analytics-grid">
            <div class="analytics-card">
                <h3>Total Requests</h3>
                <div class="number"><?php echo $analytics['total_requests']; ?></div>
            </div>
            <div class="analytics-card">
                <h3>Pending Requests</h3>
                <div class="number"><?php echo $analytics['pending_requests']; ?></div>
            </div>
            <div class="analytics-card">
                <h3>Completed Requests</h3>
                <div class="number"><?php echo $analytics['completed_requests']; ?></div>
            </div>
            <div class="analytics-card">
                <h3>Total Users</h3>
                <div class="number"><?php echo $analytics['total_users']; ?></div>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts-container">
            <div class="chart-card">
                <h3>Device Type Distribution</h3>
                <canvas id="deviceTypeChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>Service Type Distribution</h3>
                <canvas id="serviceTypeChart"></canvas>
            </div>
            <div class="chart-card">
                <h3>Monthly Request Trends</h3>
                <canvas id="monthlyTrendsChart"></canvas>
            </div>
        </div>

        <!-- Requests Table -->
        <table class="requests-table">
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>User</th>
                    <th>Service Type</th>
                    <th>Device Type</th>
                    <th>Quantity</th>
                    <th>Details</th>
                    <th>Preferred Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?php echo $request['id']; ?></td>
                        <td>
                            <div class="user-info">
                                <?php echo htmlspecialchars($request['username']); ?>
                                <br>
                                <small><?php echo htmlspecialchars($request['email']); ?></small>
                            </div>
                        </td>
                        <td>
                            <span class="service-type"><?php echo htmlspecialchars($request['service_type']); ?></span>
                        </td>
                        <td><?php echo htmlspecialchars($request['device_type']); ?></td>
                        <td><?php echo htmlspecialchars($request['quantity']); ?></td>
                        <td>
                            <div class="request-details">
                                <p><strong>Condition:</strong> <?php echo htmlspecialchars($request['device_condition']); ?></p>
                                <p><strong>Address:</strong> <?php echo htmlspecialchars($request['pickup_address']); ?></p>
                                <p><strong>Requested:</strong> <?php echo date('M j, Y', strtotime($request['created_at'])); ?></p>
                            </div>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($request['preferred_date'])); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                <?php echo ucfirst($request['status']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="" style="display: flex; gap: 0.5rem;">
                                <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                <select name="status" class="status-select">
                                    <option value="pending" <?php echo $request['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="approved" <?php echo $request['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="completed" <?php echo $request['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="rejected" <?php echo $request['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                                <textarea name="email_message" class="email-message" placeholder="Additional message for user (optional)"></textarea>
                                <button type="submit" class="update-btn">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        // Device Type Chart
        new Chart(document.getElementById('deviceTypeChart'), {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_column($device_types, 'device_type')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($device_types, 'count')); ?>,
                    backgroundColor: ['#3498db', '#2ecc71', '#e74c3c', '#f1c40f', '#9b59b6']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Service Type Chart
        new Chart(document.getElementById('serviceTypeChart'), {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_column($service_types, 'service_type')); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($service_types, 'count')); ?>,
                    backgroundColor: ['#3498db', '#2ecc71', '#e74c3c']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Monthly Trends Chart
        new Chart(document.getElementById('monthlyTrendsChart'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthly_trends, 'month')); ?>,
                datasets: [{
                    label: 'Requests',
                    data: <?php echo json_encode(array_column($monthly_trends, 'count')); ?>,
                    borderColor: '#3498db',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</body>
</html> 