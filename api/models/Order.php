<?php
/**
 * Order Model
 */

class Order {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Create order
     */
    public function create($user_id, $data) {
        // Start transaction
        $this->db->begin_transaction();

        try {
            // Insert order
            $order_number = 'LYN-' . date('YmdHis') . rand(100, 999);
            $query = "INSERT INTO orders (user_id, order_number, total_amount, payment_method, delivery_type, status, created_at) 
                      VALUES (?, ?, ?, ?, ?, 'proses', NOW())";

            $stmt = $this->db->prepare($query);
            $stmt->bind_param(
                "isdss",
                $user_id,
                $order_number,
                $data['total_amount'],
                $data['payment_method'],
                $data['delivery_type']
            );
            $stmt->execute();
            $order_id = $stmt->insert_id;

            // Insert order items
            if (!empty($data['items'])) {
                $query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt = $this->db->prepare($query);

                foreach ($data['items'] as $item) {
                    $stmt->bind_param("iiii", $order_id, $item['product_id'], $item['quantity'], $item['price']);
                    $stmt->execute();
                }
            }

            // Insert customer info
            $query = "INSERT INTO order_customers (order_id, name, phone, address, city, postal_code) 
                      VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($query);
            $stmt->bind_param(
                "isssss",
                $order_id,
                $data['customer_name'],
                $data['customer_phone'],
                $data['customer_address'],
                $data['customer_city'],
                $data['customer_postal_code']
            );
            $stmt->execute();

            $this->db->commit();

            return [
                'success' => true,
                'order_id' => $order_id,
                'order_number' => $order_number,
                'message' => 'Pesanan berhasil dibuat'
            ];

        } catch (Exception $e) {
            $this->db->rollback();
            return [
                'success' => false,
                'message' => 'Gagal membuat pesanan: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get user orders
     */
    public function get_user_orders($user_id, $status = null) {
        $query = "SELECT o.*, 
                  COUNT(oi.id) as item_count,
                  oc.name, oc.phone, oc.address, oc.city, oc.postal_code
                  FROM orders o
                  LEFT JOIN order_items oi ON o.id = oi.order_id
                  LEFT JOIN order_customers oc ON o.id = oc.order_id
                  WHERE o.user_id = ?";

        $params = [$user_id];
        $param_types = 'i';

        if ($status) {
            $query .= " AND o.status = ?";
            $params[] = $status;
            $param_types .= 's';
        }

        $query .= " GROUP BY o.id ORDER BY o.created_at DESC";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param($param_types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }

        return $orders;
    }

    /**
     * Get order detail
     */
    public function get_detail($order_id) {
        $query = "SELECT o.*, oc.name, oc.phone, oc.address, oc.city, oc.postal_code
                  FROM orders o
                  LEFT JOIN order_customers oc ON o.id = oc.order_id
                  WHERE o.id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        if (!$order) {
            return null;
        }

        // Get items
        $query = "SELECT oi.*, p.name as product_name 
                  FROM order_items oi
                  LEFT JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $order['items'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        return $order;
    }

    /**
     * Get all orders (Admin)
     */
    public function get_all_orders($status = null, $limit = 50, $offset = 0) {
        $query = "SELECT o.*, oc.name, oc.phone, COUNT(oi.id) as item_count
                  FROM orders o
                  LEFT JOIN order_customers oc ON o.id = oc.order_id
                  LEFT JOIN order_items oi ON o.id = oi.order_id
                  WHERE 1=1";

        $params = [];
        $param_types = '';

        if ($status) {
            $query .= " AND o.status = ?";
            $params[] = $status;
            $param_types .= 's';
        }

        $query .= " GROUP BY o.id ORDER BY o.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $param_types .= 'ii';

        $stmt = $this->db->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($param_types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }

        return $orders;
    }

    /**
     * Update order status
     */
    public function update_status($order_id, $status) {
        $allowed_status = ['proses', 'dikemas', 'dikirim', 'selesai', 'batal'];
        
        if (!in_array($status, $allowed_status)) {
            return ['success' => false, 'message' => 'Status tidak valid'];
        }

        $query = "UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("si", $status, $order_id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Status pesanan diperbarui'];
        }

        return ['success' => false, 'message' => 'Gagal mengupdate status'];
    }

    /**
     * Get pending orders count
     */
    public function get_pending_count() {
        $query = "SELECT COUNT(*) as count FROM orders WHERE status = 'proses'";
        $result = $this->db->query($query);
        $row = $result->fetch_assoc();
        return $row['count'];
    }
}

?>
