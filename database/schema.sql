-- Church Management System Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS church_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE church_system;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    role ENUM('admin', 'pastor', 'member') DEFAULT 'member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(200),
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_event_date (event_date),
    INDEX idx_created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user
-- Password: admin123 (change this after first login!)
INSERT INTO users (username, email, password, first_name, last_name, role) 
VALUES (
    'admin',
    'admin@church.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin123
    'Admin',
    'User',
    'admin'
);

-- Insert sample pastor user
-- Password: pastor123
INSERT INTO users (username, email, password, first_name, last_name, role) 
VALUES (
    'pastor',
    'pastor@church.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: pastor123
    'John',
    'Pastor',
    'pastor'
);

-- Members table
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    date_of_birth DATE,
    hometown VARCHAR(100),
    father_name VARCHAR(100),
    father_location VARCHAR(200),
    mother_name VARCHAR(100),
    mother_location VARCHAR(200),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_name (first_name, last_name),
    INDEX idx_date_of_birth (date_of_birth),
    INDEX idx_created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample events
INSERT INTO events (title, description, event_date, event_time, location, created_by) 
VALUES 
(
    'Sunday Service',
    'Weekly Sunday worship service with prayer, music, and sermon.',
    DATE_ADD(CURDATE(), INTERVAL 7 DAY),
    '10:00:00',
    'Main Sanctuary',
    1
),
(
    'Bible Study',
    'Weekly Bible study session for all members.',
    DATE_ADD(CURDATE(), INTERVAL 3 DAY),
    '19:00:00',
    'Fellowship Hall',
    1
),
(
    'Youth Group Meeting',
    'Monthly youth group gathering with activities and discussion.',
    DATE_ADD(CURDATE(), INTERVAL 14 DAY),
    '18:00:00',
    'Youth Center',
    1
);


