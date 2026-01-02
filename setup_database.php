<?php

$host = 'localhost';
$username = 'root';
$password = '';

try {
    // Connect to MySQL without selecting a database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS ewaste_management");
    echo "Database 'ewaste_management' created successfully.<br>";
    
    // Select the database
    $pdo->exec("USE ewaste_management");
    
    // Create users table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'admin') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    echo "Table 'users' created successfully.<br>";
    
    // Create collection_requests table
    $pdo->exec("CREATE TABLE IF NOT EXISTS collection_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        device_type VARCHAR(50) NOT NULL,
        device_condition TEXT NOT NULL,
        pickup_address TEXT NOT NULL,
        preferred_date DATE NOT NULL,
        quantity INT NOT NULL DEFAULT 1,
        service_type VARCHAR(50) NOT NULL,
        status ENUM('pending', 'approved', 'completed', 'rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id)
    )");
    echo "Table 'collection_requests' created successfully.<br>";
    
    // Create an admin user
    $admin_username = 'admin';
    $admin_email = 'admin@example.com';
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Check if admin already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$admin_email]);
    $admin_exists = $stmt->fetch();
    
    if (!$admin_exists) {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$admin_username, $admin_email, $admin_password, 'admin']);
        echo "Admin user created successfully.<br>";
        echo "Admin email: admin@example.com<br>";
        echo "Admin password: admin123<br>";
    } else {
        echo "Admin user already exists.<br>";
    }
    
    // Create additional admins
    $additional_admins = [
        ['admin2', 'admin2@example.com', 'admin234'],
        ['admin3', 'admin3@example.com', 'admin345'],
    ];
    foreach ($additional_admins as $admin) {
        list($username, $email, $plain_password) = $admin;
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if (!$stmt->fetch()) {
            $hashed = password_hash($plain_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $email, $hashed, 'admin']);
            echo "Admin user created: $email (password: $plain_password)<br>";
        } else {
            echo "Admin user already exists: $email<br>";
        }
    }
    
    echo "<br>Database setup completed successfully!";
    
} catch(PDOException $e) {
    echo "Setup failed: " . $e->getMessage();
    die();
}
?> 