<?php
/**
 * Visitor Controller
 * Handles visitor registration and management
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/Visitor.php';
require_once __DIR__ . '/../models/Event.php';

class VisitorController {
    private $visitor;
    private $event;

    public function __construct() {
        $this->visitor = new Visitor();
        $this->event = new Event();
    }

    /**
     * List all visitors
     */
    public function index() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $visitors = $this->visitor->getAll();
        include __DIR__ . '/../views/visitors/index.php';
    }

    /**
     * Show visitor registration form for an event
     */
    public function create() {
        AuthMiddleware::requireLogin();

        $event_id = $_GET['event_id'] ?? 0;
        
        if (!$event_id) {
            $_SESSION['error'] = 'Event ID is required';
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        $event = $this->event->getById($event_id);
        
        if (!$event) {
            $_SESSION['error'] = 'Event not found';
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        include __DIR__ . '/../views/visitors/create.php';
    }

    /**
     * Store visitor in database
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        $this->visitor->event_id = $_POST['event_id'] ?? 0;
        $this->visitor->full_name = $_POST['full_name'] ?? '';
        $this->visitor->phone = $_POST['phone'] ?? '';
        $this->visitor->address = $_POST['address'] ?? '';
        $this->visitor->visit_status = $_POST['visit_status'] ?? 'Just Visiting/First Timer';

        // Validate
        $errors = $this->visitor->validate();
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['form_data'] = [
                'event_id' => $this->visitor->event_id,
                'full_name' => $this->visitor->full_name,
                'phone' => $this->visitor->phone,
                'address' => $this->visitor->address,
                'visit_status' => $this->visitor->visit_status
            ];
            header('Location: ' . BASE_URL . 'index.php?action=visitors&method=create&event_id=' . $this->visitor->event_id);
            exit();
        }

        if ($this->visitor->create()) {
            $_SESSION['success'] = 'Visitor registered successfully';
            header('Location: ' . BASE_URL . 'index.php?action=events&method=show&id=' . $this->visitor->event_id);
            exit();
        } else {
            $_SESSION['error'] = 'Failed to register visitor';
            header('Location: ' . BASE_URL . 'index.php?action=visitors&method=create&event_id=' . $this->visitor->event_id);
            exit();
        }
    }

    /**
     * Show visitor details
     */
    public function show() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $id = $_GET['id'] ?? 0;
        $visitor = $this->visitor->getById($id);

        if (!$visitor) {
            $_SESSION['error'] = 'Visitor not found';
            header('Location: ' . BASE_URL . 'index.php?action=visitors');
            exit();
        }

        $event = $this->event->getById($visitor['event_id']);
        include __DIR__ . '/../views/visitors/show.php';
    }

    /**
     * Show edit form
     */
    public function edit() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $id = $_GET['id'] ?? 0;
        $visitor = $this->visitor->getById($id);

        if (!$visitor) {
            $_SESSION['error'] = 'Visitor not found';
            header('Location: ' . BASE_URL . 'index.php?action=visitors');
            exit();
        }

        include __DIR__ . '/../views/visitors/edit.php';
    }

    /**
     * Update visitor
     */
    public function update() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=visitors');
            exit();
        }

        $this->visitor->id = $_POST['id'] ?? 0;
        $this->visitor->full_name = $_POST['full_name'] ?? '';
        $this->visitor->phone = $_POST['phone'] ?? '';
        $this->visitor->address = $_POST['address'] ?? '';
        $this->visitor->visit_status = $_POST['visit_status'] ?? '';

        // Validate
        $errors = $this->visitor->validate();
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: ' . BASE_URL . 'index.php?action=visitors&method=edit&id=' . $this->visitor->id);
            exit();
        }

        if ($this->visitor->update()) {
            $_SESSION['success'] = 'Visitor updated successfully';
            header('Location: ' . BASE_URL . 'index.php?action=visitors&method=show&id=' . $this->visitor->id);
            exit();
        } else {
            $_SESSION['error'] = 'Failed to update visitor';
            header('Location: ' . BASE_URL . 'index.php?action=visitors&method=edit&id=' . $this->visitor->id);
            exit();
        }
    }

    /**
     * Delete visitor
     */
    public function delete() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $id = $_POST['id'] ?? $_GET['id'] ?? 0;
        
        $visitor = $this->visitor->getById($id);
        if (!$visitor) {
            $_SESSION['error'] = 'Visitor not found';
            header('Location: ' . BASE_URL . 'index.php?action=visitors');
            exit();
        }

        $this->visitor->id = $id;
        
        if ($this->visitor->delete()) {
            $_SESSION['success'] = 'Visitor deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete visitor';
        }

        header('Location: ' . BASE_URL . 'index.php?action=visitors');
        exit();
    }

    /**
     * Show visitors for a specific event
     */
    public function eventVisitors() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $event_id = $_GET['event_id'] ?? 0;
        
        if (!$event_id) {
            $_SESSION['error'] = 'Event ID is required';
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        $event = $this->event->getById($event_id);
        
        if (!$event) {
            $_SESSION['error'] = 'Event not found';
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        $visitors = $this->visitor->getByEventId($event_id);
        $statistics = $this->visitor->getEventStatistics($event_id);
        
        include __DIR__ . '/../views/visitors/event_visitors.php';
    }

    /**
     * Export visitors to CSV
     */
    public function exportCsv() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $event_id = $_GET['event_id'] ?? null;

        if ($event_id) {
            $event = $this->event->getById($event_id);
            if (!$event) {
                $_SESSION['error'] = 'Event not found';
                header('Location: ' . BASE_URL . 'index.php?action=events');
                exit();
            }
            $visitors = $this->visitor->getByEventId($event_id);
            $filename = 'visitors_event_' . $event_id . '_' . date('Y-m-d_His');
        } else {
            $visitors = $this->visitor->getAll();
            $filename = 'visitors_all_' . date('Y-m-d_His');
        }

        // Set headers
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');

        // Create file pointer
        $output = fopen('php://output', 'w');

        // Add BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Write header
        fputcsv($output, [
            'ID',
            'Full Name',
            'Phone',
            'Address',
            'Visit Status',
            'Event',
            'Registration Date'
        ]);

        // Write data
        foreach ($visitors as $visitor) {
            fputcsv($output, [
                $visitor['id'],
                $visitor['full_name'],
                $visitor['phone'],
                $visitor['address'],
                $visitor['visit_status'],
                $visitor['event_title'] ?? 'N/A',
                $visitor['created_at']
            ]);
        }

        fclose($output);
        exit();
    }
}
?>
