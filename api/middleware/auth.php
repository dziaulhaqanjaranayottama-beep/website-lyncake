<?php
/**
 * Authentication Middleware
 */

require_once __DIR__ . '/../config/functions.php';

class AuthMiddleware {
    private $db;
    private $token;
    private $user;

    public function __construct($db) {
        $this->db = $db;
        $this->token = get_bearer_token();
    }

    /**
     * Verify JWT Token
     */
    public function verify_token() {
        if (!$this->token) {
            json_response([
                'success' => false,
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        $query = "SELECT u.*, 
                  CASE WHEN a.id IS NOT NULL THEN 'admin' ELSE 'user' END as role
                  FROM users u 
                  LEFT JOIN admins a ON u.id = a.user_id 
                  WHERE u.token = ? AND u.token_expires > NOW()";
        
        $stmt = $this->db->prepare($query);
        if (!$stmt) {
            json_response(['success' => false, 'message' => 'Query error'], 500);
        }

        $stmt->bind_param("s", $this->token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response([
                'success' => false,
                'message' => 'Token tidak valid atau sudah expired'
            ], 401);
        }

        $this->user = $result->fetch_assoc();
        return $this->user;
    }

    /**
     * Get current user
     */
    public function get_user() {
        return $this->user ?? $this->verify_token();
    }

    /**
     * Check if user is admin
     */
    public function is_admin() {
        $user = $this->get_user();
        return $user['role'] === 'admin';
    }

    /**
     * Require admin
     */
    public function require_admin() {
        if (!$this->is_admin()) {
            json_response([
                'success' => false,
                'message' => 'Akses ditolak. Hanya admin yang diizinkan'
            ], 403);
        }
    }

    /**
     * Get user ID
     */
    public function get_user_id() {
        $user = $this->get_user();
        return $user['id'];
    }
}

?>
