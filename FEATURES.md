# New Features Documentation

## Feature 1: Event Flyer Upload & Dashboard Slideshow

### Overview
This feature allows administrators and pastors to upload flyer images for events, which are then displayed as an auto-rotating slideshow on the dashboard.

### Implementation Details

#### Database Changes
- Added `flyer_path` column to the `events` table
- Migration file: `database/migration_add_event_flyer.sql`

#### File Upload
- Upload directory: `uploads/flyers/`
- Supported formats: JPG, PNG, WEBP
- Maximum file size: 5MB
- Files are automatically renamed with unique identifiers
- Old files are deleted when events are updated or deleted

#### Features
- Upload flyer during event creation
- Update or remove flyer when editing events
- Automatic file cleanup on event deletion
- Secure file validation (type and size checking)

#### Dashboard Slideshow
- Displays all upcoming events with flyers
- Auto-rotates every 5 seconds
- Shows event title, date, time, and location overlay
- Responsive design for all screen sizes
- Bootstrap carousel with smooth transitions
- Navigation controls (previous/next buttons and indicators)

### Usage
1. Create or edit an event
2. Upload a flyer image (JPG, PNG, or WEBP, max 5MB)
3. The flyer will automatically appear in the dashboard slideshow if the event is upcoming

---

## Feature 2: Event Attendance Tracking

### Overview
A comprehensive attendance tracking system that records attendance counts and financial information for events.

### Implementation Details

#### Database Changes
- Created `attendance_records` table
- Migration file: `database/migration_add_attendance_table.sql`

#### Features

**Attendance Counts:**
- Number of Males
- Number of Females
- Number of Children
- Total Attendance (auto-calculated)

**Financial Records:**
- Offering Amount
- Tithe Amount

**Additional Information:**
- Linked to specific events
- Date and time stamp for each record
- Notes field for additional information
- Recorded by (user who created the record)
- Created and updated timestamps

#### Access Control
- All logged-in users can view and create attendance records
- All logged-in users can edit and delete their own records (or all records if admin/pastor)

#### Views

1. **Index Page** (`views/attendance/index.php`)
   - Lists all attendance records
   - Filter by event
   - View, edit, and delete actions

2. **Create Page** (`views/attendance/create.php`)
   - Form to create new attendance record
   - Auto-calculates total attendance
   - Validation for positive numbers only

3. **Edit Page** (`views/attendance/edit.php`)
   - Edit existing attendance records
   - Same validation as create page

4. **Show Page** (`views/attendance/show.php`)
   - Detailed view of attendance record
   - Visual breakdown of attendance counts
   - Financial summary

5. **Reports Page** (`views/attendance/reports.php`)
   - Overall statistics
   - Date range filtering
   - Summary of totals and averages
   - Financial summaries

### Usage

#### Creating an Attendance Record
1. Navigate to Attendance > New Record
2. Select an event
3. Enter date and time
4. Enter attendance counts (males, females, children)
5. Enter financial amounts (offering, tithe)
6. Add optional notes
7. Submit

#### Viewing Reports
1. Navigate to Attendance > Reports
2. Optionally filter by date range
3. View statistics and summaries

### Validation
- Attendance counts must be non-negative integers
- Financial amounts must be non-negative numbers
- Event selection is required
- Date and time are required

---

## Installation Instructions

### Database Migrations

Run the following SQL migrations in order:

1. **Add flyer_path to events table:**
   ```sql
   -- Run: database/migration_add_event_flyer.sql
   ```

2. **Create attendance_records table:**
   ```sql
   -- Run: database/migration_add_attendance_table.sql
   ```

### Directory Setup

1. Create the uploads directory structure:
   ```bash
   mkdir -p uploads/flyers
   chmod 755 uploads
   chmod 755 uploads/flyers
   ```

2. The `.htaccess` file in the uploads directory will protect against direct PHP execution while allowing image access.

### Configuration

The following constants are defined in `config/config.php`:
- `UPLOAD_DIR`: Base upload directory path
- `UPLOAD_URL`: Base upload URL
- `MAX_FILE_SIZE`: Maximum file size (5MB default)
- `ALLOWED_IMAGE_TYPES`: Allowed image MIME types

### Testing

1. **Test Flyer Upload:**
   - Create a new event with a flyer
   - Verify it appears on the dashboard slideshow
   - Edit the event and replace the flyer
   - Delete the event and verify the file is removed

2. **Test Attendance Tracking:**
   - Create an attendance record
   - Verify total is auto-calculated
   - View the record details
   - Edit the record
   - View reports and verify statistics

---

## Notes

- The slideshow uses Bootstrap 5's carousel component with built-in auto-rotation
- File uploads are validated on both client and server side
- All financial amounts are stored as DECIMAL(10,2) for precision
- Attendance totals are automatically calculated and cannot be manually edited
- The system maintains referential integrity with foreign key constraints



