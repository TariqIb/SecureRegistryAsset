-- Create Database
CREATE DATABASE IF NOT EXISTS secure_asset_db;
USE secure_asset_db;

-- Table: Users (Implements Role-Based Access)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'employee') DEFAULT 'employee',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: Assets (The data we are protecting)
CREATE TABLE assets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    serial_number VARCHAR(100) NOT NULL UNIQUE,
    value DECIMAL(10, 2) NOT NULL,
    assigned_to VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SEED DATA (Default Admin)
-- Password is 'Password123!'
INSERT INTO users (username, password_hash, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('employee', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee');

-- SEED DATA (Initial Assets)
INSERT INTO assets (item_name, serial_number, value, assigned_to) VALUES 
('Dell XPS 15', 'DX-9982-A', 1500.00, 'Alice Smith'),
('MacBook Pro M2', 'MB-7721-Q', 2100.00, 'Bob Jones');
