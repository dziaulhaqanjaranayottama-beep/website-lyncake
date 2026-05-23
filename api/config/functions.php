<?php
/**
 * Helper Functions
 */

// Response JSON
function json_response($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Validation
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_phone($phone) {
    return preg_match('/^(\+62|0)[0-9]{9,12}$/', str_replace(' ', '', $phone));
}

// Password hashing
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Generate token
function generate_token($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

// CORS Headers
function set_cors_headers() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Content-Type: application/json');
    
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

// Get Bearer Token
function get_bearer_token() {
    $headers = getallheaders();
    if (isset($headers['Authorization'])) {
        $matches = [];
        if (preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            return $matches[1];
        }
    }
    return null;
}

// Format currency
function format_currency($amount) {
    return 'IDR ' . number_format($amount, 0, ',', '.');
}

// Format date
function format_date($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

// File upload
function upload_file($file_key, $allowed_types = ['jpg', 'jpeg', 'png', 'gif'], $max_size = 5242880) {
    if (!isset($_FILES[$file_key])) {
        return ['success' => false, 'message' => 'File tidak ditemukan'];
    }

    $file = $_FILES[$file_key];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed: ' . $file['error']];
    }

    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'File terlalu besar (max 5MB)'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_types)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan'];
    }

    $filename = uniqid() . '.' . $ext;
    $upload_dir = __DIR__ . '/../../uploads/products/';
    $filepath = $upload_dir . $filename;

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename, 'path' => '/uploads/products/' . $filename];
    }

    return ['success' => false, 'message' => 'Gagal mengupload file'];
}

// Sanitize input
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Get request data
function get_request_data() {
    $input = file_get_contents('php://input');
    return json_decode($input, true) ?? $_POST ?? [];
}

// Get request method
function get_request_method() {
    return strtoupper($_SERVER['REQUEST_METHOD']);
}

// Get route from URL
function get_route($prefix = '/api/') {
    $request_uri = $_SERVER['REQUEST_URI'];
    $script_name = dirname($_SERVER['SCRIPT_NAME']);
    
    $route = substr($request_uri, strlen($script_name) + strlen($prefix) - 1);
    $route = explode('?', $route)[0];
    
    return trim($route, '/');
}

?>
