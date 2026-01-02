CREATE DATABASE IF NOT EXISTS ewaste_management;
USE ewaste_management;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS collection_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    device_type VARCHAR(100) NOT NULL,
    device_condition TEXT,
    pickup_address TEXT NOT NULL,
    preferred_date DATE,
    quantity INT NOT NULL DEFAULT 1,
    service_type ENUM('Recycling & Disposal', 'Data Cleaning', 'Offloading Assets') NOT NULL DEFAULT 'Recycling & Disposal',
    status ENUM('pending', 'approved', 'completed', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
); 