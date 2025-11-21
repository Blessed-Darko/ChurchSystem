<?php
/**
 * Script to create members table
 * Run this file once to create the members table in your database
 */

require_once __DIR__ . '/../config/database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();

    if (!$conn) {
        die("Error: Could not connect to database. Please check your database configuration.");
    }

    $sql = "CREATE TABLE IF NOT EXISTS members (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $conn->exec($sql);
    
    echo "<h2 style='color: green;'>✓ Success!</h2>";
    echo "<p>The members table has been created successfully.</p>";
    echo "<p><a href='../index.php?action=members'>Go to Members Page</a></p>";
    
} catch(PDOException $e) {
    echo "<h2 style='color: red;'>✗ Error!</h2>";
    echo "<p>Error creating table: " . $e->getMessage() . "</p>";
    echo "<p>Please make sure:</p>";
    echo "<ul>";
    echo "<li>The database 'church_system' exists</li>";
    echo "<li>The users table exists (required for foreign key)</li>";
    echo "<li>You have proper database permissions</li>";
    echo "</ul>";
}
?>




