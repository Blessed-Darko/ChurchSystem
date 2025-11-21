<?php
/**
 * Password Hash Generator Utility
 * Use this script to generate password hashes for the database
 * 
 * Usage: Run this file in browser or CLI to generate password hashes
 */

// If running from command line
if (php_sapi_name() === 'cli') {
    if (isset($argv[1])) {
        $password = $argv[1];
        echo "Password: " . $password . "\n";
        echo "Hash: " . password_hash($password, PASSWORD_BCRYPT) . "\n";
    } else {
        echo "Usage: php generate_password_hash.php <password>\n";
        echo "Example: php generate_password_hash.php admin123\n";
    }
    exit;
}

// If running from browser
?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Hash Generator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Password Hash Generator</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="text" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Generate Hash</button>
                    </form>
                    
                    <?php if (isset($_POST['password'])): ?>
                        <hr>
                        <div class="alert alert-info">
                            <strong>Password:</strong> <?php echo htmlspecialchars($_POST['password']); ?><br>
                            <strong>Hash:</strong> 
                            <code class="d-block mt-2 p-2 bg-light">
                                <?php echo password_hash($_POST['password'], PASSWORD_BCRYPT); ?>
                            </code>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="alert alert-warning mt-3">
                <strong>Note:</strong> Delete this file after generating your password hashes for security!
            </div>
        </div>
    </div>
</body>
</html>









