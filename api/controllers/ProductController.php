<?php
/**
 * Product Controller
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../config/functions.php';

class ProductController {
    private $db;
    private $product_model;

    public function __construct($db) {
        $this->db = $db;
        $this->product_model = new Product($db);
    }

    /**
     * Get all products
     */
    public function get_all() {
        if (get_request_method() !== 'GET') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        $tag = $_GET['tag'] ?? null;
        $search = $_GET['search'] ?? null;

        $products = $this->product_model->get_all($tag, $search);

        json_response([
            'success' => true,
            'count' => count($products),
            'data' => $products
        ]);
    }

    /**
     * Get product detail
     */
    public function get_detail() {
        if (get_request_method() !== 'GET') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        if (empty($_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID produk tidak ditemukan'], 400);
        }

        $product = $this->product_model->get_by_id($_GET['id']);

        if (!$product) {
            json_response(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        json_response([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Add product (Admin only)
     */
    public function add() {
        if (get_request_method() !== 'POST') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        // Check authorization
        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        // Verify admin
        $query = "SELECT u.id FROM users u 
                  INNER JOIN admins a ON u.id = a.user_id 
                  WHERE u.token = ? AND u.token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Hanya admin yang dapat menambah produk'], 403);
        }

        $data = get_request_data();

        // Validate input
        if (empty($data['name']) || empty($data['price']) || empty($data['description'])) {
            json_response(['success' => false, 'message' => 'Field wajib tidak boleh kosong'], 400);
        }

        // Handle image upload
        if (isset($_FILES['image'])) {
            $upload = upload_file('image');
            if (!$upload['success']) {
                json_response(['success' => false, 'message' => $upload['message']], 400);
            }
            $data['img'] = $upload['path'];
        }

        $data['tag'] = $data['tag'] ?? 'all';
        $result = $this->product_model->add($data);

        http_response_code($result['success'] ? 201 : 400);
        json_response($result);
    }

    /**
     * Update product (Admin only)
     */
    public function update() {
        if (get_request_method() !== 'PUT') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        // Check authorization
        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        // Verify admin
        $query = "SELECT u.id FROM users u 
                  INNER JOIN admins a ON u.id = a.user_id 
                  WHERE u.token = ? AND u.token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Hanya admin yang dapat mengupdate produk'], 403);
        }

        if (empty($_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID produk tidak ditemukan'], 400);
        }

        $data = get_request_data();
        $result = $this->product_model->update($_GET['id'], $data);

        http_response_code($result['success'] ? 200 : 400);
        json_response($result);
    }

    /**
     * Delete product (Admin only)
     */
    public function delete() {
        if (get_request_method() !== 'DELETE') {
            json_response(['success' => false, 'message' => 'Method tidak diizinkan'], 405);
        }

        // Check authorization
        $token = get_bearer_token();
        if (!$token) {
            json_response(['success' => false, 'message' => 'Token tidak ditemukan'], 401);
        }

        // Verify admin
        $query = "SELECT u.id FROM users u 
                  INNER JOIN admins a ON u.id = a.user_id 
                  WHERE u.token = ? AND u.token_expires > NOW()";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            json_response(['success' => false, 'message' => 'Hanya admin yang dapat menghapus produk'], 403);
        }

        if (empty($_GET['id'])) {
            json_response(['success' => false, 'message' => 'ID produk tidak ditemukan'], 400);
        }

        $result = $this->product_model->delete($_GET['id']);
        json_response($result);
    }
}

?>
