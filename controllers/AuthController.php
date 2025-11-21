<?php
/**
 * Authentication Controller
 * Handles login, registration, and logout
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class AuthController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    /**
     * Show login page
     */
    public function showLogin() {
        if (AuthMiddleware::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'index.php?action=dashboard');
            exit();
        }
        include __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Handle login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'Please fill in all fields';
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }

        $userData = $this->user->authenticate($username, $password);

        if ($userData) {
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['username'] = $userData['username'];
            $_SESSION['user_role'] = $userData['role'];
            $_SESSION['first_name'] = $userData['first_name'];
            $_SESSION['last_name'] = $userData['last_name'];
            $_SESSION['last_activity'] = time();

            header('Location: ' . BASE_URL . 'index.php?action=dashboard');
            exit();
        } else {
            $_SESSION['error'] = 'Invalid username or password';
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        }
    }

    /**
     * Show registration page
     */
    public function showRegister() {
        if (AuthMiddleware::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'index.php?action=dashboard');
            exit();
        }
        include __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Handle registration
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=register');
            exit();
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');

        // Validation
        $errors = [];

        if (empty($username) || empty($email) || empty($password) || empty($first_name) || empty($last_name)) {
            $errors[] = 'All fields are required';
        }

        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters';
        }

        if ($password !== $confirm_password) {
            $errors[] = 'Passwords do not match';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email address';
        }

        if ($this->user->usernameExists($username)) {
            $errors[] = 'Username already exists';
        }

        if ($this->user->emailExists($email)) {
            $errors[] = 'Email already exists';
        }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: ' . BASE_URL . 'index.php?action=register');
            exit();
        }

        // Create user
        $this->user->username = $username;
        $this->user->email = $email;
        $this->user->password = $password;
        $this->user->first_name = $first_name;
        $this->user->last_name = $last_name;
        $this->user->role = 'member'; // Default role

        if ($this->user->create()) {
            $_SESSION['success'] = 'Registration successful! Please login.';
            header('Location: ' . BASE_URL . 'index.php?action=login');
            exit();
        } else {
            $_SESSION['error'] = 'Registration failed. Please try again.';
            header('Location: ' . BASE_URL . 'index.php?action=register');
            exit();
        }
    }

    /**
     * Handle logout
     */
    public function logout() {
        AuthMiddleware::logout();
        header('Location: ' . BASE_URL . 'index.php?action=login');
        exit();
    }
}
?>



