-- =============================================
-- LynCakes Database Schema
-- Setup database untuk aplikasi LynCakes
-- =============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS lyncakes_db;
USE lyncakes_db;

-- =============================================
-- USERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    postal_code VARCHAR(10),
    token VARCHAR(255),
    token_expires DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_email (email),
    KEY idx_token (token)
);

-- =============================================
-- ADMINS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- =============================================
-- PRODUCTS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    rating DECIMAL(3, 1) DEFAULT 4.5,
    tag VARCHAR(50) DEFAULT 'all',
    img VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_status (status),
    KEY idx_tag (tag)
);

-- =============================================
-- ORDERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(12, 2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'transfer',
    delivery_type VARCHAR(50) DEFAULT 'pickup',
    status ENUM('proses', 'dikemas', 'dikirim', 'selesai', 'batal') DEFAULT 'proses',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    KEY idx_user_id (user_id),
    KEY idx_status (status),
    KEY idx_order_number (order_number)
);

-- =============================================
-- ORDER ITEMS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- =============================================
-- ORDER CUSTOMERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS order_customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50) NOT NULL,
    postal_code VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- =============================================
-- REVIEWS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    KEY idx_product_id (product_id),
    KEY idx_status (status)
);

-- =============================================
-- SEED DATA
-- =============================================

-- Insert default products
INSERT INTO products (name, description, price, rating, tag, img, status) VALUES
('Cake Tape Original', 'Cake Tape original dengan cita rasa alami yang lembut dan legit. Teksturnya moist dan mudah dinikmati.', 47000, 4.5, 'all', '/uploads/products/cake-tape-original.jpg', 'active'),
('Cake Tape Chocochips', 'Cake Tape lembut dengan taburan chocochips yang melimpah. Perpaduan manisnya coklat dengan aroma tape yang khas.', 50000, 4.7, 'trending', '/uploads/products/cake-tape-choco.jpg', 'active'),
('Cake Tape Cheese', 'Cake Tape lembut dengan sentuhan keju yang gurih dan ringan. Perpaduan manis alami tape dan gurihnya keju.', 50000, 4.9, 'best', '/uploads/products/cake-tape-cheese.jpg', 'active'),
('Cake Tape Raisin', 'Cake Tape dengan tambahan kismis manis yang memperkaya cita rasa. Perpaduan manis alami tape dan tekstur kenyal kismis.', 50000, 4.5, 'all', '/uploads/products/cake-tape-raisin.jpg', 'active'),
('Cake Tape Choco Cheese', 'Perpaduan sempurna antara coklat dan keju dalam satu loyang Cake Tape.', 55000, 4.6, 'trending', '/uploads/products/cake-tape-chococheese.jpg', 'active'),
('Cake Tape Choco Raisin', 'Cake Tape lembut dengan perpaduan coklat dan kismis. Manisnya coklat berpadu dengan tekstur kenyal kismis.', 55000, 4.5, 'trending', '/uploads/products/cake-tape-chocoraisin.jpg', 'active'),
('Cake Tape Raisin Cheese', 'Kombinasi tiga kebaikan dalam satu loyang: Cake Tape, keju gurih, dan kismis manis kenyal.', 58000, 4.7, 'best', '/uploads/products/cake-tape-raisincheese.jpg', 'active');

-- Insert demo admin account (email: admin@lyncakes.com, password: admin123)
INSERT INTO users (name, email, password, phone) VALUES
('Administrator LynCakes', 'admin@lyncakes.com', '$2y$10$Q8KmKj5K3xV3K5K5K5K5K.Q8KmKj5K3xV3K5K5K5K5K5KQ8KmKj5K', '081234567890');

INSERT INTO admins (user_id) VALUES (1);

-- =============================================
-- INDEXES
-- =============================================
CREATE INDEX idx_created_at ON orders(created_at);
CREATE INDEX idx_product_rating ON products(rating DESC);

COMMIT;
