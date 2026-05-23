<?php
/**
 * Main API Router
 * Entry point untuk semua API requests
 */

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Load dependencies
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'middleware/auth.php';

// Load controllers
require_once 'controllers/AuthController.php';
require_once 'controllers/ProductController.php';
require_once 'controllers/OrderController.php';
require_once 'controllers/ReviewController.php';

// Get request method and route
$method = strtoupper($_SERVER['REQUEST_METHOD']);
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$script_name = dirname($_SERVER['SCRIPT_NAME']);
$route = substr($request_uri, strlen($script_name));
$route = trim($route, '/');

// Remove /api/ prefix if exists
if (strpos($route, 'api/') === 0) {
    $route = substr($route, 4);
}

// Parse route
$route_parts = explode('/', $route);
$endpoint = $route_parts[0] ?? '';
$action = $route_parts[1] ?? '';
$id = $_GET['id'] ?? null;

// Route mapping
try {
    switch ($endpoint) {
        // Authentication routes
        case 'auth':
            $controller = new AuthController($conn);
            switch ($action) {
                case 'register':
                    $controller->register();
                    break;
                case 'login':
                    $controller->login();
                    break;
                case 'logout':
                    $controller->logout();
                    break;
                case 'me':
                    $controller->me();
                    break;
                case 'profile':
                    $controller->update_profile();
                    break;
                default:
                    json_response(['success' => false, 'message' => 'Action tidak ditemukan'], 404);
            }
            break;

        // Product routes
        case 'products':
            $controller = new ProductController($conn);
            switch ($action) {
                case 'list':
                case '':
                    $controller->get_all();
                    break;
                case 'detail':
                    $controller->get_detail();
                    break;
                case 'add':
                    $controller->add();
                    break;
                case 'update':
                    $controller->update();
                    break;
                case 'delete':
                    $controller->delete();
                    break;
                default:
                    json_response(['success' => false, 'message' => 'Action tidak ditemukan'], 404);
            }
            break;

        // Order routes
        case 'orders':
            $controller = new OrderController($conn);
            switch ($action) {
                case 'create':
                    $controller->create();
                    break;
                case 'list':
                case 'my-orders':
                    $controller->get_user_orders();
                    break;
                case 'detail':
                    $controller->get_detail();
                    break;
                case 'all':
                    $controller->get_all();
                    break;
                case 'update-status':
                    $controller->update_status();
                    break;
                default:
                    json_response(['success' => false, 'message' => 'Action tidak ditemukan'], 404);
            }
            break;

        // Review routes
        case 'reviews':
            $controller = new ReviewController($conn);
            switch ($action) {
                case 'add':
                    $controller->add();
                    break;
                case 'product':
                    $controller->get_product_reviews();
                    break;
                case 'pending':
                    $controller->get_pending();
                    break;
                case 'approve':
                    $controller->approve();
                    break;
                case 'delete':
                    $controller->delete();
                    break;
                default:
                    json_response(['success' => false, 'message' => 'Action tidak ditemukan'], 404);
            }
            break;

        // Health check
        case 'health':
            json_response(['success' => true, 'message' => 'API is running']);
            break;

        default:
            json_response(['success' => false, 'message' => 'Endpoint tidak ditemukan'], 404);
    }

} catch (Exception $e) {
    json_response([
        'success' => false,
        'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    ], 500);
}

// Close database connection
$conn->close();

?>
