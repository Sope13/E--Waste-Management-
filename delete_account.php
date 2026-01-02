<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $password = $_POST['password'];
    
    // Verify password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        try {
            // Start transaction
            $pdo->beginTransaction();
            
            // Delete user's collection requests
            $stmt = $pdo->prepare("DELETE FROM collection_requests WHERE user_id = ?");
            $stmt->execute([$user_id]);
            
            // Delete user account
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            
            // Commit transaction
            $pdo->commit();
            
            // Destroy session
            session_destroy();
            
            // Redirect to home page with success message
            session_start(); // Start session again to set message
            $_SESSION['success_message'] = "Your account has been successfully deleted.";
            header("Location: index.php");
            exit();
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $pdo->rollBack();
            $_SESSION['error_message'] = "Failed to delete account. Please try again.";
            header("Location: dashboard.php");
            exit();
        }
    } else {
        $_SESSION['error_message'] = "Incorrect password. Please try again.";
        header("Location: dashboard.php");
        exit();
    }
}
?> 