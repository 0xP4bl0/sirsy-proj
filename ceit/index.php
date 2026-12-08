<?php
declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\RequestController;
use App\Core\Router;

require __DIR__ . '/app/config/config.php';
require __DIR__ . '/app/helpers.php';

$router = new Router();

// The login screen is the default display at /.
$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);

$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);

$router->get('/logout', [AuthController::class, 'logout']);

// Placeholder destination after authentication is implemented.
$router->get('/dashboard', [HomeController::class, 'index']);
$router->get('/profile', [HomeController::class, 'profile']);

$router->get('/admin', [AdminController::class, 'index']);
$router->post('/admin/action', [AdminController::class, 'action']);

$router->get('/request', [RequestController::class, 'create']);
$router->post('/request', [RequestController::class, 'store']);
$router->get('/requests', [RequestController::class, 'index']);
$router->get('/request-details', [RequestController::class, 'show']);
$router->get('/documents', [RequestController::class, 'documents']);
$router->get('/attachment', [RequestController::class, 'attachment']);

// Forward /api/* to the self-contained JSON API.
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = is_string($uri) ? $uri : '/';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if ($base !== '' && $base !== '/' && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}
$uri = '/' . trim($uri, '/');

if (str_starts_with($uri, '/api')) {
    require __DIR__ . '/app/views/api/index.php';
    return;
}

$router->dispatch();
