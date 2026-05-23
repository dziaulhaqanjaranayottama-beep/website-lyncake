<?php
/**
 * Review Controller
 */

require_once __DIR__ . '/../models/Review.php';
require_once __DIR__ . '/../config/functions.php';

class ReviewController {
    private $db;
    private $review_model;

    public function __construct($db) {
        $this->db = $db;
        $this->review_model = new Review($db);
    }

    /**
     * Add review
     */
    public function add() {
        if (get_request_method() !== 'POST') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        if (empty($_GET['product_id'])) {
            json_response(['success' => false, 'message' => 'ID produk tidak ditemukan'], 400);
        }

        // Get user from token
        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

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

        // Validate input
        if (empty($data['name']) || empty($data['rating']) || empty($data['comment'])) {
            json_response(['success' => false, 'message' => 'Semua field harus diisi'], 400);
        }

        if ($data['rating'] < 1 || $data['rating'] > 5) {
            json_response(['success' => false, 'message' => 'Rating harus antara 1-5'], 400);
        }

        $result = $this->review_model->add($_GET['product_id'], $user['id'], $data);
        
        http_response_code($result['success'] ? 201 : 400);
        json_response($result);
    }

    /**
     * Get product reviews
     */
    public function get_product_reviews() {
        if (get_request_method() !== 'GET') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        if (empty($_GET['product_id'])) {
            json_response(['success' => false, 'message' => 'ID produk tidak ditemukan'], 400);
        }

        $reviews = $this->review_model->get_product_reviews($_GET['product_id']);

        json_response([
            'success' => true,
            'count' => count($reviews),
            'data' => $reviews
        ]);
    }

    /**
     * Get pending reviews (Admin only)
     */
    public function get_pending() {
        if (get_request_method() !== 'GET') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        // Verify admin
        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        $query = "SELECT u.id FROM users u 
                  INNER JOIN admins a ON u.id = a.user_id 
                  WHERE u.token = ? AND u.token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Hanya admin yang dapat mengakses'], 403);
        }

        $limit = $_GET['limit'] ?? 20;
        $offset = $_GET['offset'] ?? 0;

        $reviews = $this->review_model->get_pending_reviews($limit, $offset);

        json_response([
            'success' => true,
            'count' => count($reviews),
            'data' => $reviews
        ]);
    }

    /**
     * Approve review (Admin only)
     */
    public function approve() {
        if (get_request_method() !== 'PUT') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        if (empty($_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID ulasan tidak ditemukan'], 400);
        }

        // Verify admin
        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        $query = "SELECT u.id FROM users u 
                  INNER JOIN admins a ON u.id = a.user_id 
                  WHERE u.token = ? AND u.token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Hanya admin yang dapat menyetujui'], 403);
        }

        $result = $this->review_model->approve($_GET['id']);
        json_response($result);
    }

    /**
     * Delete review (Admin only)
     */
    public function delete() {
        if (get_request_method() !== 'DELETE') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        if (empty($_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID ulasan tidak ditemukan'], 400);
        }

        // Verify admin
        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        $query = "SELECT u.id FROM users u 
                  INNER JOIN admins a ON u.id = a.user_id 
                  WHERE u.token = ? AND u.token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Hanya admin yang dapat menghapus'], 403);
        }

        $result = $this->review_model->delete($_GET['id']);
        json_response($result);
    }
}

?>
