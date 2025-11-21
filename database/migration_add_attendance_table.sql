-- Migration: Create attendance_records table
USE church_system;

CREATE TABLE IF NOT EXISTS attendance_records (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



