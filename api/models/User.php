<?php
/**
 * User Model
 */

class User {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Register user
     */
    public function register($name, $email, $password, $phone) {
        // Check if email already exists
        $query = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => 'Email sudah terdaftar'];
        }

        // Insert new user
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $query = "INSERT INTO users (name, email, password, phone, created_at) 
                  VALUES (?, ?, ?, ?, NOW())";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $phone);
        
        if ($stmt->execute()) {
            return ['success' => true, 'user_id' => $stmt->insert_id, 'message' => 'Registrasi berhasil'];
        }

        return ['success' => false, 'message' => 'Registrasi gagal'];
    }

    /**
     * Login user
     */
    public function login($email, $password) {
        $query = "SELECT u.*, 
                  CASE WHEN a.id IS NOT NULL THEN 'admin' ELSE 'user' END as role
                  FROM users u 
                  LEFT JOIN admins a ON u.id = a.user_id 
                  WHERE u.email = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return ['success' => false, 'message' => 'Email tidak ditemukan'];
        }

        $user = $result->fetch_assoc();

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Password salah'];
        }

        // Generate token
        $token = bin2hex(random_bytes(32));
        $token_expires = date('Y-m-d H:i:s', time() + (30 * 24 * 60 * 60)); // 30 hari

        // Update token
        $query = "UPDATE users SET token = ?, token_expires = ? WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("ssi", $token, $token_expires, $user['id']);
        $stmt->execute();

        unset($user['password']);

        return [
            'success' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $user
        ];
    }

    /**
     * Get user by ID
     */
    public function get_by_id($id) {
        $query = "SELECT u.*, 
                  CASE WHEN a.id IS NOT NULL THEN 'admin' ELSE 'user' END as role
                  FROM users u 
                  LEFT JOIN admins a ON u.id = a.user_id 
                  WHERE u.id = ?";
        
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        $user = $result->fetch_assoc();
        unset($user['password']);
        unset($user['token']);
        
        return $user;
    }

    /**
     * Update profile
     */
    public function update_profile($id, $data) {
        $allowed_fields = ['name', 'phone', 'address', 'city', 'postal_code'];
        $set_clauses = [];
        $params = [];
        $param_types = '';

        foreach ($data as $key => $value) {
            if (in_array($key, $allowed_fields)) {
                $set_clauses[] = "$key = ?";
                $params[] = $value;
                $param_types .= 's';
            }
        }

        if (empty($set_clauses)) {
            return ['success' => false, 'message' => 'Tidak ada data yang diupdate'];
        }

        $params[] = $id;
        $param_types .= 'i';

        $query = "UPDATE users SET " . implode(', ', $set_clauses) . " WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param($param_types, ...$params);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Profil diperbarui'];
        }

        return ['success' => false, 'message' => 'Gagal mengupdate profil'];
    }

    /**
     * Logout
     */
    public function logout($id) {
        $query = "UPDATE users SET token = NULL, token_expires = NULL WHERE id = ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Logout berhasil'];
        }

        return ['success' => false, 'message' => 'Logout gagal'];
    }
}

?>
