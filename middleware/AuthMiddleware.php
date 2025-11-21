<?php
/**
 * Authentication Middleware
 * Handles authentication and authorization checks
 */

class AuthMiddleware {
    /**
     * Check if user is logged in
     * @return bool
     */
    public static function isLoggedIn() {
        if (!isset($_SESSION['user_id'])) {
            return false;
        }

        // Check session timeout
        if (isset($_SESSION['last_activity']) && 
            (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
            self::logout();
            return false;
        }

        $_SESSION['last_activity'] = time();
        return true;
    }

    /**
     * Require login - redirect if not logged in
     */
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
    }

    /**
     * Require specific role
     * @param string|array $roles Required role(s)
     */
    public static function requireRole($roles) {
        self::requireLogin();
        
        if (!isset($_SESSION['user_role'])) {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }

        $userRole = $_SESSION['user_role'];
        $requiredRoles = is_array($roles) ? $roles : [$roles];

        if (!in_array($userRole, $requiredRoles)) {
            header('Location: ' . BASE_URL . 'index.php?action=unauthorized');
            exit();
        }
    }

    /**
     * Check if user has specific role
     * @param string|array $roles
     * @return bool
     */
    public static function hasRole($roles) {
        if (!isset($_SESSION['user_role'])) {
            return false;
        }

        $userRole = $_SESSION['user_role'];
        $requiredRoles = is_array($roles) ? $roles : [$roles];

        return in_array($userRole, $requiredRoles);
    }

    /**
     * Logout user
     */
    public static function logout() {
        $_SESSION = array();
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        session_destroy();
    }
}
?>



