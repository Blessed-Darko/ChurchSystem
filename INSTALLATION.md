# Installation Guide

## Quick Start

### Step 1: Database Setup

1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Click on **"New"** to create a new database
3. Name it: `church_system`
4. Click **"Import"** tab
5. Choose file: `database/schema.sql`
6. Click **"Go"** to import

**OR** manually run the SQL commands from `database/schema.sql`

### Step 2: Verify Configuration

1. Open `config/database.php`
2. Verify these settings match your XAMPP setup:
   ```php
   private $host = "localhost";
   private $db_name = "church_system";
   private $username = "root";
   private $password = "";
   ```

### Step 3: Start Services

1. Open **XAMPP Control Panel**
2. Start **Apache**
3. Start **MySQL**

### Step 4: Access the Application

Open your browser and navigate to:
```
http://localhost/church System/
```

**Note**: If you get a 404 error, try:
```
http://localhost/church%20System/
```

### Step 5: Login

Use the default admin credentials:
- **Username**: `admin`
- **Password**: `admin123`

**⚠️ IMPORTANT**: Change the default password immediately after first login!

## Troubleshooting

### Database Connection Error

**Problem**: "Connection error" or database not found

**Solution**:
1. Ensure MySQL is running in XAMPP
2. Verify database `church_system` exists
3. Check credentials in `config/database.php`
4. Make sure you imported `database/schema.sql`

### Page Not Found (404)

**Problem**: Pages show 404 error

**Solution**:
1. Check Apache is running
2. Verify `.htaccess` file exists in root directory
3. Ensure `mod_rewrite` is enabled in Apache
4. Try accessing with URL encoding: `http://localhost/church%20System/`

### Session Not Working

**Problem**: Login doesn't persist

**Solution**:
1. Check PHP session directory is writable
2. Verify `session_start()` is called (in `config/config.php`)
3. Clear browser cookies and try again

### CSS/JS Not Loading

**Problem**: Page looks unstyled

**Solution**:
1. Check `BASE_URL` in `config/config.php` matches your installation path
2. Verify `assets/` folder exists with `css/` and `js/` subfolders
3. Check browser console for 404 errors on assets

## Directory Structure Verification

Ensure your directory structure looks like this:

```
church System/
├── assets/
│   ├── css/
│   └── js/
├── config/
├── controllers/
├── database/
├── middleware/
├── models/
├── views/
├── .htaccess
├── index.php
└── README.md
```

## Next Steps

After successful installation:

1. **Change default passwords** for admin and pastor accounts
2. **Create your first event** to test the system
3. **Register new members** or invite them to register
4. **Customize** the church name and branding in views
5. **Review security settings** in `config/config.php` for production

## Production Deployment

Before deploying to production:

1. Set `error_reporting(0)` in `config/config.php`
2. Set `ini_set('display_errors', 0)` in `config/config.php`
3. Change all default passwords
4. Use strong database credentials
5. Enable HTTPS/SSL
6. Configure proper file permissions
7. Set up regular database backups

## Support

If you encounter issues not covered here, check:
- PHP error logs in XAMPP
- Apache error logs
- Browser console for JavaScript errors
- Database connection status in phpMyAdmin

