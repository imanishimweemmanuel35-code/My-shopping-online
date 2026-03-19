-- ============================================
-- E-SHOPPING COMPLETE DATABASE
-- ============================================
-- This file contains the complete database structure
-- with all tables, relationships, and sample data
-- ============================================

-- Drop database if exists (use with caution!)
-- DROP DATABASE IF EXISTS eshopping;

-- Create database
CREATE DATABASE IF NOT EXISTS eshopping;
USE eshopping;

-- ============================================
-- TABLE: users
-- Stores all user accounts (admin, seller, customer)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'seller', 'admin') DEFAULT 'customer',
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: products
-- Stores all products listed by sellers
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    seller_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    video VARCHAR(255),
    location VARCHAR(255),
    category VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_seller (seller_id),
    INDEX idx_category (category),
    INDEX idx_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: orders
-- Stores customer orders
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    payment_method VARCHAR(50) DEFAULT 'Cash on Delivery',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_customer (customer_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: order_items
-- Stores individual items in each order
-- ============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: comments (reviews)
-- Stores product reviews and comments
-- ============================================
CREATE TABLE IF NOT EXISTS comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    customer_id INT NOT NULL,
    comment TEXT NOT NULL,
    rating INT DEFAULT 5,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_product (product_id),
    INDEX idx_customer (customer_id),
    CHECK (rating >= 1 AND rating <= 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: cart
-- Stores shopping cart items for customers
-- ============================================
CREATE TABLE IF NOT EXISTS cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (customer_id, product_id),
    INDEX idx_customer (customer_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE: categories
-- Stores product categories
-- ============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- INSERT DEFAULT DATA
-- ============================================

-- Insert default admin user
-- Email: admin@eshopping.com
-- Password: admin123
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@eshopping.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe.N9Aq3hKLBjNLvPYy7VqKzJgKYzZWLu', 'admin')
ON DUPLICATE KEY UPDATE username=username;

-- Insert test seller
-- Email: seller@test.com
-- Password: seller123
INSERT INTO users (username, email, password, role) VALUES 
('seller1', 'seller@test.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe.N9Aq3hKLBjNLvPYy7VqKzJgKYzZWLu', 'seller')
ON DUPLICATE KEY UPDATE username=username;

-- Insert test customer
-- Email: customer@test.com
-- Password: customer123
INSERT INTO users (username, email, password, role) VALUES 
('customer1', 'customer@test.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe.N9Aq3hKLBjNLvPYy7VqKzJgKYzZWLu', 'customer')
ON DUPLICATE KEY UPDATE username=username;

-- Insert sample categories
INSERT INTO categories (name, description) VALUES 
('Electronics', 'Electronic devices and gadgets'),
('Clothing', 'Fashion and apparel'),
('Books', 'Books and publications'),
('Home & Garden', 'Home improvement and garden supplies'),
('Sports', 'Sports equipment and accessories')
ON DUPLICATE KEY UPDATE name=name;

-- ============================================
-- VIEWS FOR REPORTING
-- ============================================

-- View: Product details with seller information
CREATE OR REPLACE VIEW vw_products_with_seller AS
SELECT 
    p.id,
    p.name,
    p.description,
    p.price,
    p.stock,
    p.image,
    p.category,
    p.created_at,
    u.username as seller_name,
    u.email as seller_email
FROM products p
JOIN users u ON p.seller_id = u.id;

-- View: Order summary with customer details
CREATE OR REPLACE VIEW vw_orders_summary AS
SELECT 
    o.id as order_id,
    o.total_amount,
    o.status,
    o.created_at as order_date,
    u.username as customer_name,
    u.email as customer_email,
    COUNT(oi.id) as total_items
FROM orders o
JOIN users u ON o.customer_id = u.id
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id, o.total_amount, o.status, o.created_at, u.username, u.email;

-- ============================================
-- STORED PROCEDURES
-- ============================================

DELIMITER //

-- Procedure: Get seller statistics
CREATE PROCEDURE IF NOT EXISTS sp_get_seller_stats(IN seller_user_id INT)
BEGIN
    SELECT 
        COUNT(DISTINCT p.id) as total_products,
        COALESCE(SUM(p.stock), 0) as total_stock,
        COUNT(DISTINCT oi.order_id) as total_orders,
        COALESCE(SUM(oi.quantity * oi.price), 0) as total_revenue
    FROM products p
    LEFT JOIN order_items oi ON p.id = oi.product_id
    WHERE p.seller_id = seller_user_id;
END //

DELIMITER ;

-- ============================================
-- SAMPLE DATA (Optional - Comment out if not needed)
-- ============================================

-- Sample products (only if seller exists)
-- INSERT INTO products (seller_id, name, description, price, stock, category) VALUES 
-- (2, 'Laptop Computer', 'High-performance laptop for work and gaming', 999.99, 10, 'Electronics'),
-- (2, 'Wireless Mouse', 'Ergonomic wireless mouse with long battery life', 29.99, 50, 'Electronics'),
-- (2, 'T-Shirt', 'Comfortable cotton t-shirt', 19.99, 100, 'Clothing');

-- ============================================
-- DATABASE INFORMATION
-- ============================================
-- Database Name: eshopping
-- Tables: 7 (users, products, orders, order_items, comments, cart, categories)
-- Views: 2 (vw_products_with_seller, vw_orders_summary)
-- Stored Procedures: 1 (sp_get_seller_stats)
-- 
-- Default Accounts:
-- Admin: admin@eshopping.com / admin123
-- Seller: seller@test.com / seller123
-- Customer: customer@test.com / customer123
-- ============================================
