-- Migration: Add flyer_path column to events table
USE church_system;

ALTER TABLE events 
ADD COLUMN flyer_path VARCHAR(255) NULL AFTER location;



