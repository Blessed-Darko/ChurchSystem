<?php
/**
 * Attendance Controller
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/Attendance.php';
require_once __DIR__ . '/../models/Event.php';

class AttendanceController {
    private $attendance;
    private $event;

    public function __construct() {
        $this->attendance = new Attendance();
        $this->event = new Event();
    }

    /**
     * List all attendance records
     */
    public function index() {
        AuthMiddleware::requireLogin();
        
        $eventId = $_GET['event_id'] ?? null;
        $attendanceRecords = $this->attendance->getAll($eventId);
        $events = $this->event->getAll('all');

        include __DIR__ . '/../views/attendance/index.php';
    }

    /**
     * Show attendance record details
     */
    public function show() {
        AuthMiddleware::requireLogin();

        $id = $_GET['id'] ?? 0;
        $record = $this->attendance->getById($id);

        if (!$record) {
            header('Location: ' . BASE_URL . 'index.php?action=attendance');
            exit();
        }

        include __DIR__ . '/../views/attendance/show.php';
    }

    /**
     * Show create attendance form
     */
    public function create() {
        AuthMiddleware::requireLogin();

        $eventId = $_GET['event_id'] ?? null;
        $events = $this->event->getAll('all');

        include __DIR__ . '/../views/attendance/create.php';
    }

    /**
     * Store new attendance record
     */
    public function store() {
        AuthMiddleware::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=attendance');
            exit();
        }

        $this->attendance->event_id = $_POST['event_id'] ?? 0;
        $this->attendance->attendance_date = $_POST['attendance_date'] ?? date('Y-m-d');
        $this->attendance->attendance_time = $_POST['attendance_time'] ?? date('H:i:s');
        $this->attendance->males = $_POST['males'] ?? 0;
        $this->attendance->females = $_POST['females'] ?? 0;
        $this->attendance->children = $_POST['children'] ?? 0;
        $this->attendance->offering_amount = $_POST['offering_amount'] ?? 0;
        $this->attendance->tithe_amount = $_POST['tithe_amount'] ?? 0;
        $this->attendance->notes = $_POST['notes'] ?? '';
        $this->attendance->recorded_by = $_SESSION['user_id'];

        // Validation
        if (empty($this->attendance->event_id)) {
            $_SESSION['error'] = 'Event is required';
            header('Location: ' . BASE_URL . 'index.php?action=attendance&method=create');
            exit();
        }

        if ($this->attendance->males < 0 || $this->attendance->females < 0 || $this->attendance->children < 0) {
            $_SESSION['error'] = 'Attendance counts cannot be negative';
            header('Location: ' . BASE_URL . 'index.php?action=attendance&method=create');
            exit();
        }

        if ($this->attendance->offering_amount < 0 || $this->attendance->tithe_amount < 0) {
            $_SESSION['error'] = 'Financial amounts cannot be negative';
            header('Location: ' . BASE_URL . 'index.php?action=attendance&method=create');
            exit();
        }

        if ($this->attendance->create()) {
            $_SESSION['success'] = 'Attendance record created successfully';
            header('Location: ' . BASE_URL . 'index.php?action=attendance');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to create attendance record';
            header('Location: ' . BASE_URL . 'index.php?action=attendance&method=create');
            exit();
        }
    }

    /**
     * Show edit attendance form
     */
    public function edit() {
        AuthMiddleware::requireLogin();

        $id = $_GET['id'] ?? 0;
        $record = $this->attendance->getById($id);

        if (!$record) {
            header('Location: ' . BASE_URL . 'index.php?action=attendance');
            exit();
        }

        $events = $this->event->getAll('all');

        include __DIR__ . '/../views/attendance/edit.php';
    }

    /**
     * Update attendance record
     */
    public function update() {
        AuthMiddleware::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?action=attendance');
            exit();
        }

        $this->attendance->id = $_POST['id'] ?? 0;
        $this->attendance->event_id = $_POST['event_id'] ?? 0;
        $this->attendance->attendance_date = $_POST['attendance_date'] ?? '';
        $this->attendance->attendance_time = $_POST['attendance_time'] ?? '';
        $this->attendance->males = $_POST['males'] ?? 0;
        $this->attendance->females = $_POST['females'] ?? 0;
        $this->attendance->children = $_POST['children'] ?? 0;
        $this->attendance->offering_amount = $_POST['offering_amount'] ?? 0;
        $this->attendance->tithe_amount = $_POST['tithe_amount'] ?? 0;
        $this->attendance->notes = $_POST['notes'] ?? '';

        // Validation
        if (empty($this->attendance->event_id)) {
            $_SESSION['error'] = 'Event is required';
            header('Location: ' . BASE_URL . 'index.php?action=attendance&method=edit&id=' . $this->attendance->id);
            exit();
        }

        if ($this->attendance->males < 0 || $this->attendance->females < 0 || $this->attendance->children < 0) {
            $_SESSION['error'] = 'Attendance counts cannot be negative';
            header('Location: ' . BASE_URL . 'index.php?action=attendance&method=edit&id=' . $this->attendance->id);
            exit();
        }

        if ($this->attendance->offering_amount < 0 || $this->attendance->tithe_amount < 0) {
            $_SESSION['error'] = 'Financial amounts cannot be negative';
            header('Location: ' . BASE_URL . 'index.php?action=attendance&method=edit&id=' . $this->attendance->id);
            exit();
        }

        if ($this->attendance->update()) {
            $_SESSION['success'] = 'Attendance record updated successfully';
            header('Location: ' . BASE_URL . 'index.php?action=attendance');
            exit();
        } else {
            $_SESSION['error'] = 'Failed to update attendance record';
            header('Location: ' . BASE_URL . 'index.php?action=attendance&method=edit&id=' . $this->attendance->id);
            exit();
        }
    }

    /**
     * Delete attendance record
     */
    public function delete() {
        AuthMiddleware::requireLogin();

        $id = $_GET['id'] ?? 0;
        $this->attendance->id = $id;

        if ($this->attendance->delete()) {
            $_SESSION['success'] = 'Attendance record deleted successfully';
        } else {
            $_SESSION['error'] = 'Failed to delete attendance record';
        }

        header('Location: ' . BASE_URL . 'index.php?action=attendance');
        exit();
    }

    /**
     * Show attendance reports/statistics
     */
    public function reports() {
        AuthMiddleware::requireLogin();

        $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
        $endDate = $_GET['end_date'] ?? date('Y-m-d');
        
        $statistics = $this->attendance->getStatistics();
        $records = $this->attendance->getByDateRange($startDate, $endDate);

        include __DIR__ . '/../views/attendance/reports.php';
    }
}
?>

