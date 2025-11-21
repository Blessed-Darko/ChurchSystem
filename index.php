<?php
/**
 * Main Entry Point
 * Router for the application
 */

require_once __DIR__ . '/config/config.php';

// Get action and method from URL
$action = $_GET['action'] ?? 'login';
$method = $_GET['method'] ?? 'index';

// Route to appropriate controller
switch ($action) {
    case 'login':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;

    case 'register':
        $controller = new AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->register();
        } else {
            $controller->showRegister();
        }
        break;

    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;

    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'events':
        $controller = new EventController();
        switch ($method) {
            case 'create':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;
            case 'edit':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->update();
                } else {
                    $controller->edit();
                }
                break;
            case 'delete':
                $controller->delete();
                break;
            case 'show':
                $controller->show();
                break;
            default:
                $controller->index();
        }
        break;

    case 'users':
        $controller = new UserController();
        switch ($method) {
            case 'profile':
                $controller->profile();
                break;
            case 'edit':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->update();
                } else {
                    $controller->edit();
                }
                break;
            default:
                $controller->index();
        }
        break;

    case 'members':
        $controller = new MemberController();
        switch ($method) {
            case 'create':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;
            case 'edit':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->update();
                } else {
                    $controller->edit();
                }
                break;
            case 'delete':
                $controller->delete();
                break;
            case 'show':
                $controller->show();
                break;
            default:
                $controller->index();
        }
        break;

    case 'attendance':
        $controller = new AttendanceController();
        switch ($method) {
            case 'create':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->store();
                } else {
                    $controller->create();
                }
                break;
            case 'edit':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $controller->update();
                } else {
                    $controller->edit();
                }
                break;
            case 'delete':
                $controller->delete();
                break;
            case 'show':
                $controller->show();
                break;
            case 'reports':
                $controller->reports();
                break;
            default:
                $controller->index();
        }
        break;

    case 'unauthorized':
        include __DIR__ . '/views/errors/unauthorized.php';
        break;

    default:
        header('Location: ' . BASE_URL . 'index.php?action=login');
        exit();
}
?>









