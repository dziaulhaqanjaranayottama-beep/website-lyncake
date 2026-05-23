<?php
/**
 * Order Controller
 */

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../config/functions.php';

class OrderController {
    private $db;
    private $order_model;

    public function __construct($db) {
        $this->db = $db;
        $this->order_model = new Order($db);
    }

    /**
     * Create order
     */
    public function create() {
        if (get_request_method() !== 'POST') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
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
        if (empty($data['items']) || empty($data['total_amount']) || 
            empty($data['customer_name']) || empty($data['customer_phone'])) {
            json_response(['success' => false, 'message' => 'Data pesanan tidak lengkap'], 400);
        }

        $data['payment_method'] = $data['payment_method'] ?? 'transfer';
        $data['delivery_type'] = $data['delivery_type'] ?? 'pickup';

        $result = $this->order_model->create($user['id'], $data);
        
        http_response_code($result['success'] ? 201 : 400);
        json_response($result);
    }

    /**
     * Get user orders
     */
    public function get_user_orders() {
        if (get_request_method() !== 'GET') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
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
        $status = $_GET['status'] ?? null;

        $orders = $this->order_model->get_user_orders($user['id'], $status);

        json_response([
            'success' => true,
            'count' => count($orders),
            'data' => $orders
        ]);
    }

    /**
     * Get order detail
     */
    public function get_detail() {
        if (get_request_method() !== 'GET') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        if (empty($_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID pesanan tidak ditemukan'], 400);
        }

        // Verify user owns this order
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

        $order = $this->order_model->get_detail($_GET['id']);

        if (!$order || $order['user_id'] != $user['id']) {
            json_response(['success' => false, 'message' => 'Pesanan tidak ditemukan'], 404);
        }

        json_response([
            'success' => true,
            'data' => $order
        ]);
    }

    /**
     * Get all orders (Admin only)
     */
    public function get_all() {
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

        $status = $_GET['status'] ?? null;
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;

        $orders = $this->order_model->get_all_orders($status, $limit, $offset);

        json_response([
            'success' => true,
            'count' => count($orders),
            'data' => $orders
        ]);
    }

    /**
     * Update order status (Admin only)
     */
    public function update_status() {
        if (get_request_method() !== 'PUT') {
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
            json_response(['success' => false, 'message' => 'Hanya admin yang dapat mengubah status'], 403);
        }

        if (empty($_GET['id']) || empty($_GET['status'])) {
            json_response(['success' => false, 'message' => 'ID atau status pesanan tidak ditemukan'], 400);
        }

        $result = $this->order_model->update_status($_GET['id'], $_GET['status']);
        json_response($result);
    }
}

?>
