# Church Management System

A professional web platform for church management built with PHP, MySQL, and Bootstrap, following the MVC (Model-View-Controller) architecture.

## Features

- **User Authentication**: Secure login and registration system
- **Role-Based Access Control**: Admin, Pastor, and Member roles
- **Event Management**: Create, view, edit, and delete church events
- **Member Management**: View and manage church members
- **Responsive Design**: Mobile-friendly interface using Bootstrap 5
- **Secure Data Handling**: Password hashing, input validation, and SQL injection prevention

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server (XAMPP recommended)
- Modern web browser

## Installation

### Option 1: Quick Setup (Recommended)

1. **Extract the project** to your web server directory:
   ```
   C:\xampp\htdocs\church System\
   ```

2. **Create the database**:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `church_system`
   - Import the SQL file from `database/schema.sql` (creates tables only)

3. **Run the setup script**:
   - Navigate to: `http://localhost/church System/setup.php`
   - Follow the on-screen instructions
   - This will create default users with proper password hashes
   - **Delete setup.php after completion for security!**

4. **Start Apache and MySQL** in XAMPP Control Panel

5. **Access the application**:
   ```
   http://localhost/church System/
   ```

### Option 2: Manual Setup

1. **Extract the project** to your web server directory:
   ```
   C:\xampp\htdocs\church System\
   ```

2. **Create the database**:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import the SQL file from `database/schema.sql`
   - Or run the SQL commands manually

3. **Generate password hashes** (if needed):
   - Use `utils/generate_password_hash.php` to create proper password hashes
   - Update the SQL file with the generated hashes

4. **Configure database connection** (if needed):
   - Edit `config/database.php`
   - Update database credentials if different from defaults:
     ```php
     private $host = "localhost";
     private $db_name = "church_system";
     private $username = "root";
     private $password = "";
     ```

4. **Configure base URL** (if needed):
   - Edit `config/config.php`
   - Update `BASE_URL` if your installation path is different

5. **Start Apache and MySQL** in XAMPP Control Panel

6. **Access the application**:
   ```
   http://localhost/church System/
   ```

## Default Login Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Note**: Change this password immediately after first login!

### Pastor Account
- **Username**: `pastor`
- **Password**: `pastor123`

## Project Structure

```
church System/
├── assets/
│   ├── css/
│   │   └── style.css          # Custom styles
│   └── js/
│       └── main.js            # JavaScript functions
├── config/
│   ├── autoload.php          # Class autoloader
│   ├── config.php            # Application configuration
│   └── database.php          # Database connection
├── controllers/
│   ├── AuthController.php    # Authentication logic
│   ├── DashboardController.php
│   ├── EventController.php   # Event management
│   └── UserController.php    # User management
├── database/
│   └── schema.sql            # Database schema
├── middleware/
│   └── AuthMiddleware.php    # Authentication middleware
├── models/
│   ├── Event.php             # Event model
│   └── User.php              # User model
├── views/
│   ├── auth/                 # Login/Register pages
│   ├── dashboard/            # Dashboard views
│   ├── events/               # Event views
│   ├── errors/               # Error pages
│   ├── layouts/              # Header/Footer
│   └── users/                # User views
├── .htaccess                 # Apache configuration
├── index.php                 # Main router
└── README.md                 # This file
```

## User Roles

- **Admin**: Full access to all features
- **Pastor**: Can manage events and view members
- **Member**: Can view events and manage own profile

## Security Features

- Password hashing using bcrypt
- Prepared statements to prevent SQL injection
- Input sanitization and validation
- Session management with timeout
- Role-based access control
- XSS protection headers

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Icons**: Bootstrap Icons
- **Architecture**: MVC Pattern

## Development

### Adding New Features

1. Create model in `models/` directory
2. Create controller in `controllers/` directory
3. Create views in `views/` directory
4. Add routes in `index.php`

### Database Changes

- Update `database/schema.sql` with new tables/changes
- Update corresponding model files

## Troubleshooting

### Database Connection Error
- Check MySQL is running in XAMPP
- Verify database credentials in `config/database.php`
- Ensure database `church_system` exists

### Page Not Found
- Check `.htaccess` is present
- Verify `mod_rewrite` is enabled in Apache
- Check `BASE_URL` in `config/config.php`

### Session Issues
- Check PHP session directory is writable
- Verify `session_start()` is called in `config/config.php`

## License

This project is open source and available for church use.

## Support

For issues or questions, please contact your system administrator.

---

**Note**: Remember to change default passwords and configure security settings for production use!

