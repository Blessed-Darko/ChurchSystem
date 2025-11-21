<?php
/**
 * Dashboard Controller
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Member.php';

class DashboardController {
    public function index() {
        AuthMiddleware::requireLogin();

        $eventModel = new Event();
        $memberModel = new Member();

        $upcomingEvents = $eventModel->getAll('upcoming');
        $totalMembers = count($memberModel->getAll());
        $totalEvents = count($eventModel->getAll('all'));
        $eventsWithFlyers = $eventModel->getEventsWithFlyers();

        include __DIR__ . '/../views/dashboard/index.php';
    }
}
?>



