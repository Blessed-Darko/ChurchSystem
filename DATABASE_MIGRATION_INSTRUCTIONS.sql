-- Church Management System - Database Migration Instructions
-- Run this file in your MySQL/MariaDB client to set up the visitors table

-- ============================================================================
-- VISITORS TABLE MIGRATION
-- ============================================================================

-- Drop table if it exists (for testing/re-installation)
-- Uncomment the line below if you want to recreate the table from scratch
-- DROP TABLE IF EXISTS visitors;

-- Create visitors table
CREATE TABLE IF NOT EXISTS visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    visit_status ENUM('Staying/Member', 'Just Visiting/First Timer', 'Guest') 
                 NOT NULL DEFAULT 'Just Visiting/First Timer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint to events table
    CONSTRAINT fk_visitors_event FOREIGN KEY (event_id) 
               REFERENCES events(id) ON DELETE CASCADE,
    
    -- Indexes for performance
    INDEX idx_event_id (event_id),
    INDEX idx_created_at (created_at),
    INDEX idx_visit_status (visit_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- VERIFICATION & TESTING
-- ============================================================================

-- Verify table was created successfully
SELECT TABLE_NAME, TABLE_TYPE, CREATE_TIME 
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = 'church_system' 
  AND TABLE_NAME = 'visitors';

-- Check table structure
DESCRIBE visitors;

-- Check table relationships
SELECT CONSTRAINT_NAME, TABLE_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME 
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
WHERE TABLE_NAME = 'visitors' AND TABLE_SCHEMA = 'church_system';

-- ============================================================================
-- OPTIONAL: INSERT TEST DATA
-- ============================================================================

-- Insert sample visitor records (for testing)
-- Uncomment below to add test data
/*

INSERT INTO visitors (event_id, full_name, phone, address, visit_status) VALUES
(1, 'John Smith', '+233 24 123 4567', 'Adjena, Tema', 'Just Visiting/First Timer'),
(1, 'Mary Johnson', '0241234568', '123 Church Street, Accra', 'Staying/Member'),
(2, 'Peter Williams', '+233 55 987 6543', 'Tema New Town', 'Guest'),
(2, 'Alice Brown', '(024) 555-0101', 'Central Accra', 'Just Visiting/First Timer'),
(1, 'David Lee', '0541234567', 'Osu, Accra', 'Guest');

*/

-- ============================================================================
-- HELPFUL QUERIES FOR ADMINISTRATION
-- ============================================================================

-- Get all visitors for a specific event
-- SELECT v.*, e.title as event_title 
-- FROM visitors v 
-- LEFT JOIN events e ON v.event_id = e.id 
-- WHERE v.event_id = 1;

-- Get visitor statistics
-- SELECT 
--     e.title as event_title,
--     COUNT(*) as total_visitors,
--     SUM(CASE WHEN v.visit_status = 'Staying/Member' THEN 1 ELSE 0 END) as members,
--     SUM(CASE WHEN v.visit_status = 'Just Visiting/First Timer' THEN 1 ELSE 0 END) as first_timers,
--     SUM(CASE WHEN v.visit_status = 'Guest' THEN 1 ELSE 0 END) as guests
-- FROM visitors v
-- LEFT JOIN events e ON v.event_id = e.id
-- GROUP BY e.id, e.title;

-- Get recent visitors (last 7 days)
-- SELECT v.*, e.title as event_title 
-- FROM visitors v 
-- LEFT JOIN events e ON v.event_id = e.id 
-- WHERE v.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
-- ORDER BY v.created_at DESC;

-- ============================================================================
-- DATABASE BACKUP RECOMMENDATION
-- ============================================================================

-- Before running this migration, create a backup:
-- mysqldump -u root -p church_system > backup_before_visitors_migration.sql

-- After migration, verify everything works, then create another backup:
-- mysqldump -u root -p church_system > backup_after_visitors_setup.sql

-- ============================================================================
-- NOTES
-- ============================================================================

-- 1. This migration creates the visitors table with proper relationships
-- 2. The ON DELETE CASCADE ensures visitors are removed if an event is deleted
-- 3. Timestamps are automatically managed (created_at, updated_at)
-- 4. Visit status is limited to 3 specific values using ENUM
-- 5. Indexes improve query performance for large datasets
-- 6. UTF-8 encoding supports international characters
-- 7. The table is compatible with the VisitorController.php implementation

-- If you encounter any errors:
-- - Verify the events table exists: SHOW TABLES LIKE 'events';
-- - Check event IDs are valid: SELECT id FROM events;
-- - Verify database permissions: SHOW GRANTS FOR 'username'@'localhost';

-- ============================================================================
-- END OF MIGRATION
-- ============================================================================
