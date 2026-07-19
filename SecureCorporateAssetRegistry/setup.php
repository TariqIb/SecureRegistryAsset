<?php
// Enable full error reporting to see exactly what's wrong
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'config.php';

try {
    echo "<h2>1. Testing Database Connection...</h2>";
    // Just checking if $pdo exists from config.php
    if ($pdo) {
        echo "<span style='color:green'>✔ Connected to Database successfully.</span><br>";
    }

    echo "<h2>2. Resetting Tables...</h2>";
    
    // Drop old tables to start fresh
    $pdo->exec("DROP TABLE IF EXISTS assets");
    $pdo->exec("DROP TABLE IF EXISTS users");
    echo "<span style='color:green'>✔ Old tables dropped.</span><br>";

    // Create Users Table
    $sql_users = "
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM('admin', 'employee') DEFAULT 'employee',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_users);
    echo "<span style='color:green'>✔ Users table created.</span><br>";

    // Create Assets Table
    $sql_assets = "
    CREATE TABLE assets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        item_name VARCHAR(100) NOT NULL,
        serial_number VARCHAR(100) NOT NULL UNIQUE,
        value DECIMAL(10, 2) NOT NULL,
        assigned_to VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_assets);
    echo "<span style='color:green'>✔ Assets table created.</span><br>";

    echo "<h2>3. Creating Admin User...</h2>";
    
    // Create specific hash for 'Password123!'
    $password = 'Password123!';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
    $stmt->execute(['admin', $hash, 'admin']);
    
    echo "<span style='color:green'>✔ Admin user inserted successfully.</span><br>";
    echo "<strong>Username:</strong> admin<br>";
    echo "<strong>Password:</strong> $password<br>";

    echo "<h2>4. Creating Test Data...</h2>";
    $pdo->exec("INSERT INTO assets (item_name, serial_number, value, assigned_to) VALUES ('Test Laptop', 'SN-12345', 999.99, 'Test User')");
    echo "<span style='color:green'>✔ Test asset created.</span><br>";

    echo "<hr><h3><a href='login.php'>SUCCESS! Click here to Login</a></h3>";

} catch (PDOException $e) {
    echo "<h1 style='color:red'>CRITICAL ERROR</h1>";
    echo "<strong>Error Message:</strong> " . $e->getMessage() . "<br>";
    echo "<br><strong>Troubleshooting:</strong><br>";
    echo "1. Check your config.php username/password.<br>";
    echo "2. Ensure the database 'secure_asset_db' actually exists in MariaDB.<br>";
}
?>
