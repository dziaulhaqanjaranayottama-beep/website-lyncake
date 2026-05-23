<?php
/**
 * Review Model
 */

class Review {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Add review
     */
    public function add($product_id, $user_id, $data) {
        $query = "INSERT INTO reviews (product_id, user_id, name, rating, comment, status, created_at) 
                  VALUES (?, ?, ?, ?, ?, 'pending', NOW())";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param(
            "iisds",
            $product_id,
            $user_id,
            $data['name'],
            $data['rating'],
            $data['comment']
        );

        if ($stmt->execute()) {
            return ['success' => true, 'review_id' => $stmt->insert_id];
        }

        return ['success' => false, 'message' => 'Gagal menambah ulasan'];
    }

    /**
     * Get product reviews
     */
    public function get_product_reviews($product_id) {
        $query = "SELECT id, name, rating, comment, created_at 
                  FROM reviews 
                  WHERE product_id = ? AND status = 'approved'
                  ORDER BY created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }

        return $reviews;
    }

    /**
     * Get pending reviews (Admin)
     */
    public function get_pending_reviews($limit = 20, $offset = 0) {
        $query = "SELECT r.*, p.name as product_name 
                  FROM reviews r
                  LEFT JOIN products p ON r.product_id = p.id
                  WHERE r.status = 'pending'
                  ORDER BY r.created_at DESC
                  LIMIT ? OFFSET ?";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }

        return $reviews;
    }

    /**
     * Approve review
     */
    public function approve($review_id) {
        $query = "UPDATE reviews SET status = 'approved' WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $review_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Ulasan disetujui'];
        }

        return ['success' => false, 'message' => 'Gagal menyetujui ulasan'];
    }

    /**
     * Delete review
     */
    public function delete($review_id) {
        $query = "DELETE FROM reviews WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $review_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Ulasan dihapus'];
        }

        return ['success' => false, 'message' => 'Gagal menghapus ulasan'];
    }
}

?>
