<?php
/**
 * User Controller
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    /**
     * List all users
     */
    public function index() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $users = $this->user->getAll();
        include __DIR__ . '/../views/users/index.php';
    }

    /**
     * Show user profile
     */
    public function profile() {
        AuthMiddleware::requireLogin();

        $id = $_GET['id'] ?? $_SESSION['user_id'];
        $user = $this->user->getById($id);

        if (!$user) {
            header('Location: ' . BASE_URL . 'index.php?action=dashboard');
            exit();
        }

        include __DIR__ . '/../views/users/profile.php';
    }

    /**
     * Show edit profile form
     */
    public function edit() {
        AuthMiddleware::requireLogin();

        $id = $_GET['id'] ?? $_SESSION['user_id'];
        
        // Users can only edit their own profile unless they're admin
        if ($id != $_SESSION['user_id'] && !AuthMiddleware::hasRole(['admin'])) {
            header('Location: ' . BASE_URL . 'index.php?action=users&method=profile&id=' . $_SESSION['user_id']);
            exit();
        }

        $user = $this->user->getById($id);

        if (!$user) {
            header('Location: ' . BASE_URL . 'index.php?action=dashboard');
            exit();
        }

        include __DIR__ . '/../views/users/edit.php';
    }

    /**
     * Update user profile
     */
    public function update() {
        AuthMiddleware::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=dashboard');
            exit();
        }

        $id = $_POST['id'] ?? 0;

        // Users can only update their own profile unless they're admin
        if ($id != $_SESSION['user_id'] && !AuthMiddleware::hasRole(['admin'])) {
            header('Location: ' . BASE_URL . 'index.php?action=dashboard');
            exit();
        }

        $this->user->id = $id;
        $this->user->first_name = $_POST['first_name'] ?? '';
        $this->user->last_name = $_POST['last_name'] ?? '';
        $this->user->email = $_POST['email'] ?? '';

        if (!empty($_POST['password'])) {
            $this->user->password = $_POST['password'];
        }

        if ($this->user->update()) {
            $_SESSION['success'] = 'Profile updated successfully';
            header('Location: ' . BASE_URL . 'index.php?action=users&method=profile&id=' . $id);
            exit();
        } else {
            $_SESSION['error'] = 'Failed to update profile';
            header('Location: ' . BASE_URL . 'index.php?action=users&method=edit&id=' . $id);
            exit();
        }
    }
}
?>





