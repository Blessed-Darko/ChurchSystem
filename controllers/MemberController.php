<?php
/**
 * Member Controller
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/Member.php';

class MemberController {
    private $member;

    public function __construct() {
        $this->member = new Member();
    }

    /**
     * List all members
     */
    public function index() {
        AuthMiddleware::requireLogin();
        
        $members = $this->member->getAll();
        $userRole = $_SESSION['user_role'] ?? 'member';

        include __DIR__ . '/../views/members/index.php';
    }

    /**
     * Show member details
     */
    public function show() {
        AuthMiddleware::requireLogin();

        // Only admin and pastor can view full member details
        $userRole = $_SESSION['user_role'] ?? 'member';
        if (!in_array($userRole, ['admin', 'pastor'])) {
            header('Location: ' . BASE_URL . 'index.php?action=members');
            exit();
        }

        $id = $_GET['id'] ?? 0;
        $member = $this->member->getById($id);

        if (!$member) {
            header('Location: ' . BASE_URL . 'index.php?action=members');
            exit();
        }

        include __DIR__ . '/../views/members/show.php';
    }

    /**
     * Show create member form
     */
    public function create() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        include __DIR__ . '/../views/members/create.php';
    }

    /**
     * Store new member
     */
    public function store() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=members');
            exit();
        }

        $this->member->first_name = $_POST['first_name'] ?? '';
        $this->member->last_name = $_POST['last_name'] ?? '';
        $this->member->date_of_birth = $_POST['date_of_birth'] ?? null;
        $this->member->hometown = $_POST['hometown'] ?? '';
        $this->member->father_name = $_POST['father_name'] ?? '';
        $this->member->father_location = $_POST['father_location'] ?? '';
        $this->member->mother_name = $_POST['mother_name'] ?? '';
        $this->member->mother_location = $_POST['mother_location'] ?? '';
        $this->member->created_by = $_SESSION['user_id'];

        if (empty($this->member->first_name) || empty($this->member->last_name)) {
            $_SESSION['error'] = 'First name and last name are required';
            header('Location: ' . BASE_URL . 'index.php?action=members&method=create');
            exit();
        }

        // Convert empty date to null
        if (empty($this->member->date_of_birth)) {
            $this->member->date_of_birth = null;
        }

        if ($this->member->create()) {
            $_SESSION['success'] = 'Member created successfully';
            header('Location: ' . BASE_URL . 'index.php?action=members');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to create member';
            header('Location: ' . BASE_URL . 'index.php?action=members&method=create');
            exit();
        }
    }

    /**
     * Show edit member form
     */
    public function edit() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $id = $_GET['id'] ?? 0;
        $member = $this->member->getById($id);

        if (!$member) {
            header('Location: ' . BASE_URL . 'index.php?action=members');
            exit();
        }

        include __DIR__ . '/../views/members/edit.php';
    }

    /**
     * Update member
     */
    public function update() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=members');
            exit();
        }

        $this->member->id = $_POST['id'] ?? 0;
        $this->member->first_name = $_POST['first_name'] ?? '';
        $this->member->last_name = $_POST['last_name'] ?? '';
        $this->member->date_of_birth = $_POST['date_of_birth'] ?? null;
        $this->member->hometown = $_POST['hometown'] ?? '';
        $this->member->father_name = $_POST['father_name'] ?? '';
        $this->member->father_location = $_POST['father_location'] ?? '';
        $this->member->mother_name = $_POST['mother_name'] ?? '';
        $this->member->mother_location = $_POST['mother_location'] ?? '';

        if (empty($this->member->first_name) || empty($this->member->last_name)) {
            $_SESSION['error'] = 'First name and last name are required';
            header('Location: ' . BASE_URL . 'index.php?action=members&method=edit&id=' . $this->member->id);
            exit();
        }

        // Convert empty date to null
        if (empty($this->member->date_of_birth)) {
            $this->member->date_of_birth = null;
        }

        if ($this->member->update()) {
            $_SESSION['success'] = 'Member updated successfully';
            header('Location: ' . BASE_URL . 'index.php?action=members');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to update member';
            header('Location: ' . BASE_URL . 'index.php?action=members&method=edit&id=' . $this->member->id);
            exit();
        }
    }

    /**
     * Delete member
     */
    public function delete() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $id = $_GET['id'] ?? 0;
        $this->member->id = $id;

        if ($this->member->delete()) {
            $_SESSION['success'] = 'Member deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete member';
        }

        header('Location: ' . BASE_URL . 'index.php?action=members');
        exit();
    }
}
?>


