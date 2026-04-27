<?php
session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
require_once __DIR__ . '/../app/controllers/VideoController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/AiController.php';

$route  = $_GET['route']  ?? 'home';
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($route) {

        // ---- Auth ----
        case 'login':
            $method === 'POST'
                ? (new AuthController())->login()
                : (new AuthController())->showLogin();
            break;

        case 'logout':
            (new AuthController())->logout();
            break;

        // ---- Front office ----
        case 'home':
            (new HomeController())->index();
            break;

        case 'listing':
            (new HomeController())->listing();
            break;

        case 'enroll':
            (new VideoController())->enroll();
            break;

        case 'watch':
            (new VideoController())->watch();
            break;

        case 'progress':
            (new VideoController())->progress();
            break;

        case 'like':
            (new VideoController())->like();
            break;

        // ---- AI assistant ----
        case 'ai/chat':
            (new AiController())->chat();
            break;

        // ---- Back office ----
        case 'admin':
            (new AdminController())->dashboard();
            break;

        case 'admin/formations':
            (new AdminController())->formations();
            break;

        case 'admin/formation/save':
            (new AdminController())->save();
            break;

        case 'admin/formation/delete':
            (new AdminController())->delete();
            break;

        default:
            http_response_code(404);
            echo '<h1>404 Not Found</h1><p>Unknown route: ' . htmlspecialchars($route) . '</p>';
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h1>Server error</h1><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
