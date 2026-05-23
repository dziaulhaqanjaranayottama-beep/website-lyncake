<?php
/**
 * Product Model
 */

class Product {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Get all products
     */
    public function get_all($tag = null, $search = null) {
        $query = "SELECT id, name, price, rating, tag, img, description, status 
                  FROM products WHERE status = 'active'";
        $params = [];
        $param_types = '';

        if ($tag) {
            if ($tag === 'trending') {
                $query .= " AND tag = 'trending'";
            } elseif ($tag === 'best') {
                $query .= " AND rating >= 4.8";
            }
        }

        if ($search) {
            $search_term = "%$search%";
            $query .= " AND name LIKE ?";
            $params[] = $search_term;
            $param_types .= 's';
        }

        $query .= " ORDER BY created_at DESC LIMIT 100";

        $stmt = $this->db->prepare($query);
        
        if (!empty($params)) {
            $stmt->bind_param($param_types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        return $products;
    }

    /**
     * Get product by ID
     */
    public function get_by_id($id) {
        $query = "SELECT * FROM products WHERE id = ? AND status = 'active'";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    /**
     * Add product (Admin)
     */
    public function add($data) {
        $query = "INSERT INTO products (name, price, description, tag, img, rating, status, created_at) 
                  VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())";

        $rating = $data['rating'] ?? 4.5;
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "sdsssd",
            $data['name'],
            $data['price'],
            $data['description'],
            $data['tag'],
            $data['img'],
            $rating
        );

        if ($stmt->execute()) {
            return ['success' => true, 'product_id' => $stmt->insert_id];
        }

        return ['success' => false, 'message' => 'Gagal menambah produk'];
    }

    /**
     * Update product
     */
    public function update($id, $data) {
        $allowed_fields = ['name', 'price', 'description', 'tag', 'rating', 'img'];
        $set_clauses = [];
        $params = [];
        $param_types = '';

        foreach ($data as $key => $value) {
            if (in_array($key, $allowed_fields)) {
                $set_clauses[] = "$key = ?";
                $params[] = $value;
                
                if ($key === 'price' || $key === 'rating') {
                    $param_types .= 'd';
                } else {
                    $param_types .= 's';
                }
            }
        }

        if (empty($set_clauses)) {
            return ['success' => false, 'message' => 'Tidak ada data untuk diupdate'];
        }

        $params[] = $id;
        $param_types .= 'i';

        $query = "UPDATE products SET " . implode(', ', $set_clauses) . ", updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param($param_types, ...$params);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Produk diperbarui'];
        }

        return ['success' => false, 'message' => 'Gagal mengupdate produk'];
    }

    /**
     * Delete product
     */
    public function delete($id) {
        $query = "UPDATE products SET status = 'inactive', updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Produk dihapus'];
        }

        return ['success' => false, 'message' => 'Gagal menghapus produk'];
    }
}

?>
