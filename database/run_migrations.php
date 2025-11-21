<?php
/**
 * Database Migration Runner
 * Run this script to apply all pending migrations
 * 
 * WARNING: Always backup your database before running migrations!
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Error: Could not connect to database. Please check your database configuration.");
}

echo "<h2>Running Database Migrations</h2>";
echo "<pre>";

// Migration 1: Add flyer_path to events table
echo "Migration 1: Adding flyer_path column to events table...\n";
try {
    // Check if column already exists
    $checkQuery = "SHOW COLUMNS FROM events LIKE 'flyer_path'";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        echo "  ✓ Column flyer_path already exists. Skipping...\n";
    } else {
        $migration1 = "ALTER TABLE events ADD COLUMN flyer_path VARCHAR(255) NULL AFTER location";
        $conn->exec($migration1);
        echo "  ✓ Successfully added flyer_path column\n";
    }
} catch (PDOException $e) {
    echo "  ✗ Error: " . $e->getMessage() . "\n";
}

// Migration 2: Create attendance_records table
echo "\nMigration 2: Creating attendance_records table...\n";
try {
    // Check if table already exists
    $checkQuery = "SHOW TABLES LIKE 'attendance_records'";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        echo "  ✓ Table attendance_records already exists. Skipping...\n";
    } else {
        $migration2 = "CREATE TABLE attendance_records (
            id INT AUTO_INCREMENT PRIMARY KEY,
            event_id INT NOT NULL,
            attendance_date DATE NOT NULL,
            attendance_time TIME NOT NULL,
            males INT NOT NULL DEFAULT 0,
            females INT NOT NULL DEFAULT 0,
            children INT NOT NULL DEFAULT 0,
            total_attendance INT NOT NULL DEFAULT 0,
            offering_amount DECIMAL(10, 2) DEFAULT 0.00,
            tithe_amount DECIMAL(10, 2) DEFAULT 0.00,
            notes TEXT,
            recorded_by INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
            FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_event_id (event_id),
            INDEX idx_attendance_date (attendance_date),
            INDEX idx_recorded_by (recorded_by)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        $conn->exec($migration2);
        echo "  ✓ Successfully created attendance_records table\n";
    }
} catch (PDOException $e) {
    echo "  ✗ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Migration Complete ===\n";
echo "</pre>";

echo "<p><a href='" . BASE_URL . "index.php?action=dashboard'>Go to Dashboard</a></p>";
?>



