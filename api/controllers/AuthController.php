<?php
/**
 * Authentication Controller
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/functions.php';

class AuthController {
    private $db;
    private $user_model;

    public function __construct($db) {
        $this->db = $db;
        $this->user_model = new User($db);
    }

    /**
     * Register action
     */
    public function register() {
        if (get_request_method() !== 'POST') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        $data = get_request_data();

        // Validate input
        if (empty($data['name']) || empty($data['email']) || empty($data['password']) || empty($data['phone'])) {
            json_response([
                'success' => false,
                'message' => 'Semua field harus diisi'
            ], 400);
        }

        if (!validate_email($data['email'])) {
            json_response(['success' => false, 'message' => 'Email tidak valid'], 400);
        }

        if (strlen($data['password']) < 6) {
            json_response(['success' => false, 'message' => 'Password minimal 6 karakter'], 400);
        }

        $result = $this->user_model->register(
            sanitize($data['name']),
            sanitize($data['email']),
            $data['password'],
            sanitize($data['phone'])
        );

        http_response_code($result['success'] ? 201 : 400);
        json_response($result);
    }

    /**
     * Login action
     */
    public function login() {
        if (get_request_method() !== 'POST') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        $data = get_request_data();

        // Validate input
        if (empty($data['email']) || empty($data['password'])) {
            json_response([
                'success' => false,
                'message' => 'Email dan password harus diisi'
            ], 400);
        }

        $result = $this->user_model->login(
            sanitize($data['email']),
            $data['password']
        );

        http_response_code($result['success'] ? 200 : 401);
        json_response($result);
    }

    /**
     * Get current user
     */
    public function me() {
        if (get_request_method() !== 'GET') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        // Get user from token
        $query = "SELECT id, name, email, phone, address, city, postal_code FROM users WHERE token = ? AND token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Token tidak valid'], 401);
        }

        json_response([
            'success' => true,
            'user' => $result->fetch_assoc()
        ]);
    }

    /**
     * Update profile
     */
    public function update_profile() {
        if (get_request_method() !== 'PUT') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        // Get user ID from token
        $query = "SELECT id FROM users WHERE token = ? AND token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Token tidak valid'], 401);
        }

        $user = $result->fetch_assoc();
        $data = get_request_data();

        $result = $this->user_model->update_profile($user['id'], $data);
        http_response_code($result['success'] ? 200 : 400);
        json_response($result);
    }

    /**
     * Logout
     */
    public function logout() {
        if (get_request_method() !== 'POST') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        // Get user ID from token
        $query = "SELECT id FROM users WHERE token = ? AND token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Token tidak valid'], 401);
        }

        $user = $result->fetch_assoc();
        $result = $this->user_model->logout($user['id']);

        json_response($result);
    }
}

?>
