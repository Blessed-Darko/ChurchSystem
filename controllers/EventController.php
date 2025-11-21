<?php
/**
 * Event Controller
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../utils/FileUpload.php';

class EventController {
    private $event;

    public function __construct() {
        $this->event = new Event();
    }

    /**
     * List all events
     */
    public function index() {
        AuthMiddleware::requireLogin();
        
        $filter = $_GET['filter'] ?? 'upcoming';
        $events = $this->event->getAll($filter);

        include __DIR__ . '/../views/events/index.php';
    }

    /**
     * Show event details
     */
    public function show() {
        AuthMiddleware::requireLogin();

        $id = $_GET['id'] ?? 0;
        $event = $this->event->getById($id);

        if (!$event) {
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        include __DIR__ . '/../views/events/show.php';
    }

    /**
     * Show create event form
     */
    public function create() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        include __DIR__ . '/../views/events/create.php';
    }

    /**
     * Store new event
     */
    public function store() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        $this->event->title = $_POST['title'] ?? '';
        $this->event->description = $_POST['description'] ?? '';
        $this->event->event_date = $_POST['event_date'] ?? '';
        $this->event->event_time = $_POST['event_time'] ?? '';
        $this->event->location = $_POST['location'] ?? '';
        $this->event->created_by = $_SESSION['user_id'];

        if (empty($this->event->title) || empty($this->event->event_date)) {
            $_SESSION['error'] = 'Title and date are required';
            header('Location: ' . BASE_URL . 'index.php?action=events&method=create');
            exit();
        }

        // Handle file upload
        if (isset($_FILES['flyer']) && $_FILES['flyer']['error'] === UPLOAD_ERR_OK) {
            $flyerPath = FileUpload::uploadFlyer($_FILES['flyer']);
            if ($flyerPath) {
                $this->event->flyer_path = $flyerPath;
            } else {
                $_SESSION['error'] = 'Invalid file. Please upload JPG, PNG, or WEBP image (max 5MB)';
                header('Location: ' . BASE_URL . 'index.php?action=events&method=create');
                exit();
            }
        }

        if ($this->event->create()) {
            $_SESSION['success'] = 'Event created successfully';
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to create event';
            header('Location: ' . BASE_URL . 'index.php?action=events&method=create');
            exit();
        }
    }

    /**
     * Show edit event form
     */
    public function edit() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $id = $_GET['id'] ?? 0;
        $event = $this->event->getById($id);

        if (!$event) {
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        include __DIR__ . '/../views/events/edit.php';
    }

    /**
     * Update event
     */
    public function update() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        $this->event->id = $_POST['id'] ?? 0;
        $existingEvent = $this->event->getById($this->event->id);
        
        if (!$existingEvent) {
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        }

        $this->event->title = $_POST['title'] ?? '';
        $this->event->description = $_POST['description'] ?? '';
        $this->event->event_date = $_POST['event_date'] ?? '';
        $this->event->event_time = $_POST['event_time'] ?? '';
        $this->event->location = $_POST['location'] ?? '';
        $this->event->flyer_path = $existingEvent['flyer_path'] ?? null;

        // Handle file upload if new file is provided
        if (isset($_FILES['flyer']) && $_FILES['flyer']['error'] === UPLOAD_ERR_OK) {
            // Delete old file if exists
            if (!empty($existingEvent['flyer_path'])) {
                FileUpload::deleteFile($existingEvent['flyer_path']);
            }
            
            $flyerPath = FileUpload::uploadFlyer($_FILES['flyer'], $this->event->id);
            if ($flyerPath) {
                $this->event->flyer_path = $flyerPath;
            } else {
                $_SESSION['error'] = 'Invalid file. Please upload JPG, PNG, or WEBP image (max 5MB)';
                header('Location: ' . BASE_URL . 'index.php?action=events&method=edit&id=' . $this->event->id);
                exit();
            }
        } elseif (isset($_POST['remove_flyer']) && $_POST['remove_flyer'] === '1') {
            // Remove flyer if requested
            if (!empty($existingEvent['flyer_path'])) {
                FileUpload::deleteFile($existingEvent['flyer_path']);
            }
            $this->event->flyer_path = null;
        }

        if ($this->event->update()) {
            $_SESSION['success'] = 'Event updated successfully';
            header('Location: ' . BASE_URL . 'index.php?action=events');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to update event';
            header('Location: ' . BASE_URL . 'index.php?action=events&method=edit&id=' . $this->event->id);
            exit();
        }
    }

    /**
     * Delete event
     */
    public function delete() {
        AuthMiddleware::requireRole(['admin', 'pastor']);

        $id = $_GET['id'] ?? 0;
        $this->event->id = $id;
        
        // Get event to delete associated flyer
        $event = $this->event->getById($id);
        if ($event && !empty($event['flyer_path'])) {
            FileUpload::deleteFile($event['flyer_path']);
        }

        if ($this->event->delete()) {
            $_SESSION['success'] = 'Event deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete event';
        }

        header('Location: ' . BASE_URL . 'index.php?action=events');
        exit();
    }
}
?>



