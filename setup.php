<?php
/**
 * Setup Script
 * Run this once to set up the database with default users
 * 
 * WARNING: Delete this file after setup for security!
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Only allow this to run if database is empty or in development
$database = new Database();
$conn = $database->getConnection();

if (!$conn) {
    die("Error: Could not connect to database. Please check your database configuration.");
}

// Check if users table exists and has data
$stmt = $conn->query("SELECT COUNT(*) as count FROM users");
$userCount = $stmt->fetch()['count'];

if ($userCount > 0 && !isset($_GET['force'])) {
    die("Database already has users. Add ?force=1 to URL to force setup (this will delete existing users!).");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Start transaction
        $conn->beginTransaction();
        
        // Clear existing users (if forcing)
        if (isset($_GET['force'])) {
            $conn->exec("DELETE FROM users");
            $conn->exec("DELETE FROM events");
        }
        
        // Create admin user
        $adminPassword = $_POST['admin_password'] ?? 'admin123';
        $adminHash = password_hash($adminPassword, PASSWORD_BCRYPT);
        
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, first_name, last_name, role) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute(['admin', 'admin@church.com', $adminHash, 'Admin', 'User', 'admin']);
        
        // Create pastor user
        $pastorPassword = $_POST['pastor_password'] ?? 'pastor123';
        $pastorHash = password_hash($pastorPassword, PASSWORD_BCRYPT);
        
        $stmt->execute(['pastor', 'pastor@church.com', $pastorHash, 'John', 'Pastor', 'pastor']);
        
        // Create sample events
        $eventStmt = $conn->prepare("INSERT INTO events (title, description, event_date, event_time, location, created_by) 
                                     VALUES (?, ?, ?, ?, ?, ?)");
        
        $adminId = $conn->lastInsertId() - 1; // Get admin ID (last insert - 1 since we inserted pastor after)
        
        $events = [
            ['Sunday Service', 'Weekly Sunday worship service with prayer, music, and sermon.', 
             date('Y-m-d', strtotime('+7 days')), '10:00:00', 'Main Sanctuary', $adminId],
            ['Bible Study', 'Weekly Bible study session for all members.', 
             date('Y-m-d', strtotime('+3 days')), '19:00:00', 'Fellowship Hall', $adminId],
            ['Youth Group Meeting', 'Monthly youth group gathering with activities and discussion.', 
             date('Y-m-d', strtotime('+14 days')), '18:00:00', 'Youth Center', $adminId]
        ];
        
        foreach ($events as $event) {
            $eventStmt->execute($event);
        }
        
        // Commit transaction
        $conn->commit();
        
        $success = true;
        $message = "Setup completed successfully!";
        
    } catch (Exception $e) {
        $conn->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Church System - Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-gear"></i> Church System Setup</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i> <?php echo $message; ?>
                            </div>
                            <div class="alert alert-info">
                                <strong>Default Login Credentials:</strong><br>
                                <strong>Admin:</strong> admin / <?php echo htmlspecialchars($_POST['admin_password'] ?? 'admin123'); ?><br>
                                <strong>Pastor:</strong> pastor / <?php echo htmlspecialchars($_POST['pastor_password'] ?? 'pastor123'); ?>
                            </div>
                            <a href="<?php echo BASE_URL; ?>index.php?action=login" class="btn btn-primary">
                                <i class="bi bi-arrow-right"></i> Go to Login
                            </a>
                            <div class="alert alert-warning mt-3">
                                <strong>Security:</strong> Please delete this setup.php file now!
                            </div>
                        <?php elseif (isset($error)): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                            </div>
                            <a href="setup.php" class="btn btn-primary">Try Again</a>
                        <?php else: ?>
                            <form method="POST">
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> 
                                    This will create default admin and pastor accounts.
                                </div>
                                
                                <div class="mb-3">
                                    <label for="admin_password" class="form-label">Admin Password</label>
                                    <input type="password" class="form-control" id="admin_password" 
                                           name="admin_password" value="admin123" required>
                                    <small class="form-text text-muted">Default: admin123</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="pastor_password" class="form-label">Pastor Password</label>
                                    <input type="password" class="form-control" id="pastor_password" 
                                           name="pastor_password" value="pastor123" required>
                                    <small class="form-text text-muted">Default: pastor123</small>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-play-circle"></i> Run Setup
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>












