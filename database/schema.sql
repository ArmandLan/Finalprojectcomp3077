-- ============================================
-- SoleMate Database Schema
-- Premium Shoe Store E-Commerce Platform
-- ============================================
-- Database: nyemazi_SoleMate
-- Created: March 2026
-- ============================================

-- ============================================
-- CREATE DATABASE (Uncomment if needed)
-- ============================================
-- CREATE DATABASE IF NOT EXISTS `nyemazi_SoleMate`;
-- USE `nyemazi_SoleMate`;

-- ============================================
-- TABLE 1: users
-- Stores user accounts and authentication data
-- ============================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `user_id` INT PRIMARY KEY AUTO_INCREMENT,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) NOT NULL,
    `address` TEXT,
    `phone` VARCHAR(20),
    `role` ENUM('user', 'admin') DEFAULT 'user',
    `status` ENUM('active', 'disabled') DEFAULT 'active',
    `reset_token` VARCHAR(255) NULL,
    `reset_expires` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `last_login` TIMESTAMP NULL,
    INDEX `idx_email` (`email`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 2: categories
-- Product categories (Men, Women, Kids, etc.)
-- ============================================
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
    `category_id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    `slug` VARCHAR(50) UNIQUE NOT NULL,
    `description` TEXT,
    `image` VARCHAR(255),
    `display_order` INT DEFAULT 0,
    `parent_id` INT NULL,
    FOREIGN KEY (`parent_id`) REFERENCES `categories`(`category_id`) ON DELETE SET NULL,
    INDEX `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 3: brands
-- Product brands (Nike, Adidas, Puma, etc.)
-- ============================================
DROP TABLE IF EXISTS `brands`;
CREATE TABLE `brands` (
    `brand_id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(50) UNIQUE NOT NULL,
    `logo` VARCHAR(255),
    `description` TEXT,
    INDEX `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 4: products
-- Main product catalog
-- ============================================
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
    `product_id` INT PRIMARY KEY AUTO_INCREMENT,
    `sku` VARCHAR(50) UNIQUE NOT NULL,
    `name` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(200) UNIQUE NOT NULL,
    `description` TEXT,
    `price` DECIMAL(10,2) NOT NULL,
    `sale_price` DECIMAL(10,2) NULL,
    `category_id` INT NOT NULL,
    `brand_id` INT NULL,
    `image_main` VARCHAR(255),
    `image_gallery` TEXT,
    `video_url` VARCHAR(255),
    `featured` BOOLEAN DEFAULT FALSE,
    `rating_avg` DECIMAL(3,2) DEFAULT 0,
    `rating_count` INT DEFAULT 0,
    `meta_title` VARCHAR(200),
    `meta_description` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`category_id`),
    FOREIGN KEY (`brand_id`) REFERENCES `brands`(`brand_id`),
    INDEX `idx_category` (`category_id`),
    INDEX `idx_featured` (`featured`),
    INDEX `idx_price` (`price`),
    INDEX `idx_sku` (`sku`),
    INDEX `idx_slug` (`slug`),
    FULLTEXT INDEX `idx_search` (`name`, `description`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 5: product_sizes
-- Inventory management by size
-- ============================================
DROP TABLE IF EXISTS `product_sizes`;
CREATE TABLE `product_sizes` (
    `size_id` INT PRIMARY KEY AUTO_INCREMENT,
    `product_id` INT NOT NULL,
    `size_value` VARCHAR(10) NOT NULL,
    `quantity` INT NOT NULL DEFAULT 0,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_product_size` (`product_id`, `size_value`),
    INDEX `idx_product` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 6: carts
-- Shopping cart sessions
-- ============================================
DROP TABLE IF EXISTS `carts`;
CREATE TABLE `carts` (
    `cart_id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NULL,
    `session_id` VARCHAR(100) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 7: cart_items
-- Items in shopping cart
-- ============================================
DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE `cart_items` (
    `cart_item_id` INT PRIMARY KEY AUTO_INCREMENT,
    `cart_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `size` VARCHAR(10) NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    FOREIGN KEY (`cart_id`) REFERENCES `carts`(`cart_id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`),
    INDEX `idx_cart` (`cart_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 8: orders
-- Order header information
-- ============================================
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
    `order_id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `order_number` VARCHAR(20) UNIQUE NOT NULL,
    `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `subtotal` DECIMAL(10,2) NOT NULL,
    `shipping_cost` DECIMAL(10,2) DEFAULT 0,
    `tax_amount` DECIMAL(10,2) DEFAULT 0,
    `discount_amount` DECIMAL(10,2) DEFAULT 0,
    `total_amount` DECIMAL(10,2) NOT NULL,
    `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled', 'returned') DEFAULT 'pending',
    `shipping_address` TEXT NOT NULL,
    `shipping_city` VARCHAR(50),
    `shipping_postal_code` VARCHAR(20),
    `tracking_number` VARCHAR(100),
    `payment_method` VARCHAR(50),
    `payment_status` ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    `notes` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`),
    INDEX `idx_user` (`user_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_order_number` (`order_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 9: order_items
-- Individual items within orders
-- ============================================
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
    `order_item_id` INT PRIMARY KEY AUTO_INCREMENT,
    `order_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `product_name` VARCHAR(200) NOT NULL,
    `size` VARCHAR(10) NOT NULL,
    `quantity` INT NOT NULL,
    `price` DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`order_id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`),
    INDEX `idx_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 10: reviews
-- Customer product ratings and reviews
-- ============================================
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
    `review_id` INT PRIMARY KEY AUTO_INCREMENT,
    `product_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `rating` TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    `title` VARCHAR(100),
    `comment` TEXT,
    `verified_purchase` BOOLEAN DEFAULT FALSE,
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user_product` (`user_id`, `product_id`),
    INDEX `idx_product` (`product_id`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 11: wishlist
-- User saved products
-- ============================================
DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE `wishlist` (
    `wishlist_id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `added_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user_product` (`user_id`, `product_id`),
    INDEX `idx_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 12: site_settings
-- Configuration and theme settings
-- ============================================
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
    `setting_id` INT PRIMARY KEY AUTO_INCREMENT,
    `setting_key` VARCHAR(50) UNIQUE NOT NULL,
    `setting_value` TEXT,
    `setting_type` ENUM('text', 'textarea', 'select', 'color', 'image') DEFAULT 'text',
    `category` VARCHAR(50) DEFAULT 'general',
    INDEX `idx_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 13: contact_messages
-- Contact form submissions
-- ============================================
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
    `message_id` INT PRIMARY KEY AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `subject` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLE 14: system_logs
-- System monitoring and error logging
-- ============================================
DROP TABLE IF EXISTS `system_logs`;
CREATE TABLE `system_logs` (
    `log_id` INT PRIMARY KEY AUTO_INCREMENT,
    `log_type` ENUM('info', 'warning', 'error', 'debug') DEFAULT 'info',
    `message` TEXT NOT NULL,
    `component` VARCHAR(100),
    `ip_address` VARCHAR(45),
    `user_id` INT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_type` (`log_type`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DEFAULT DATA
-- ============================================

-- ============================================
-- Insert Categories (7 records)
-- ============================================
INSERT IGNORE INTO `categories` (`name`, `slug`, `description`, `display_order`) VALUES
('Men', 'men', 'Footwear for men - athletic, casual, and formal', 1),
('Women', 'women', 'Footwear for women - stylish and comfortable', 2),
('Kids', 'kids', 'Footwear for children - durable and fun', 3),
('Athletic', 'athletic', 'Performance shoes for running and sports', 4),
('Casual', 'casual', 'Everyday comfort footwear', 5),
('Boots', 'boots', 'Durable boots for all seasons', 6),
('Sneakers', 'sneakers', 'Trendy sneakers for street style', 7);

-- ============================================
-- Insert Brands (8 records)
-- ============================================
INSERT IGNORE INTO `brands` (`name`, `logo`, `description`) VALUES
('Nike', 'assets/images/brands/nike.png', 'American multinational corporation engaged in design, development, manufacturing, and worldwide marketing and sales of footwear.'),
('Adidas', 'assets/images/brands/adidas.png', 'German multinational corporation, founded and headquartered in Herzogenaurach, Germany, that designs and manufactures shoes, clothing and accessories.'),
('Puma', 'assets/images/brands/puma.png', 'German multinational corporation that designs and manufactures athletic and casual footwear, apparel and accessories.'),
('New Balance', 'assets/images/brands/newbalance.png', 'American sports footwear and apparel brand established in 1906.'),
('Reebok', 'assets/images/brands/reebok.png', 'American fitness footwear and clothing manufacturer that produces and distributes fitness sportswear.'),
('Skechers', 'assets/images/brands/skechers.png', 'American footwear company headquartered in Manhattan Beach, California.'),
('Timberland', 'assets/images/brands/timberland.png', 'American manufacturer and retailer of outdoors wear, especially footwear.'),
('Clarks', 'assets/images/brands/clarks.png', 'British international shoe manufacturer and retailer, founded in 1825 by Cyrus Clark in Street, Somerset, England.');

-- ============================================
-- Insert Site Settings (9 records)
-- ============================================
INSERT IGNORE INTO `site_settings` (`setting_key`, `setting_value`, `setting_type`, `category`) VALUES
('site_name', 'SoleMate', 'text', 'general'),
('site_tagline', 'Premium Shoes for Every Step', 'text', 'general'),
('contact_email', 'support@solemate.com', 'text', 'contact'),
('contact_phone', '1-800-555-SHOE', 'text', 'contact'),
('template_theme', 'light', 'select', 'appearance'),
('primary_color', '#3b82f6', 'color', 'appearance'),
('secondary_color', '#1e293b', 'color', 'appearance'),
('accent_color', '#f97316', 'color', 'appearance'),
('footer_text', '© 2026 SoleMate. All rights reserved.', 'textarea', 'general');

-- ============================================
-- Insert Products (20+ records - meets requirement)
-- ============================================
INSERT IGNORE INTO `products` (`sku`, `name`, `slug`, `description`, `price`, `sale_price`, `category_id`, `brand_id`, `image_main`, `featured`, `rating_avg`, `rating_count`) VALUES
('NK-AIRMAX-001', 'Nike Air Max 270', 'nike-air-max-270', 'The Nike Air Max 270 delivers unbelievable all-day comfort with the biggest heel Air unit yet. The lightweight, breathable mesh upper features a large Max Air unit for responsive cushioning.', 150.00, 129.99, 7, 1, 'assets/images/products/NK-AIRMAX-001.jpg', 1, 4.8, 127),
('AD-ULTRA-001', 'Adidas Ultraboost 22', 'adidas-ultraboost-22', 'Responsive Ultraboost 22 offers energy return with every stride for runners. Featuring Primeknit upper and Boost midsole technology.', 180.00, 149.99, 4, 2, 'assets/images/products/AD-ULTRA-001.jpg', 1, 4.9, 89),
('PUMA-SUEDE-001', 'Puma Suede Classic', 'puma-suede-classic', 'Iconic Puma Suede with classic design and durable construction. The timeless silhouette that transcends generations.', 70.00, 54.99, 5, 3, 'assets/images/products/PUMA-SUEDE-001.jpg', 1, 4.5, 234),
('NB-574-001', 'New Balance 574', 'new-balance-574', 'The New Balance 574 combines classic style with modern comfort. A versatile sneaker for everyday wear.', 85.00, 69.99, 5, 4, 'assets/images/products/NB-574-001.jpg', 1, 4.7, 156),
('RB-CLUB-001', 'Reebok Club C 85', 'reebok-club-c-85', 'Timeless tennis-inspired silhouette with soft leather upper and comfortable cushioning.', 75.00, 59.99, 5, 5, 'assets/images/products/RB-CLUB-001.jpg', 0, 4.4, 98),
('SK-MEMORY-001', 'Skechers Memory Foam', 'skechers-memory-foam', 'Ultra-comfortable walking shoes with memory foam insole and flexible outsole.', 65.00, 49.99, 5, 6, 'assets/images/products/SK-MEMORY-001.jpg', 0, 4.3, 187),
('TB-EARTH-001', 'Timberland Earthkeepers', 'timberland-earthkeepers', 'Eco-conscious premium leather boots with durable construction and recycled materials.', 160.00, 129.99, 6, 7, 'assets/images/products/TB-EARTH-001.jpg', 1, 4.8, 67),
('CLK-DESERT-001', 'Clarks Desert Boot', 'clarks-desert-boot', 'Classic chukka boot with crepe sole and premium leather upper.', 130.00, 99.99, 6, 8, 'assets/images/products/CLK-DESERT-001.jpg', 0, 4.6, 112),
('NK-AIRF-001', 'Nike Air Force 1', 'nike-air-force-1', 'The iconic basketball shoe turned streetwear staple. Premium leather and Nike Air cushioning.', 110.00, 89.99, 7, 1, 'assets/images/products/NK-AIRF-001.jpg', 1, 4.9, 245),
('AD-STAN-001', 'Adidas Stan Smith', 'adidas-stan-smith', 'Minimalist tennis classic with premium leather upper and clean design.', 85.00, 69.99, 5, 2, 'assets/images/products/AD-STAN-001.jpg', 0, 4.5, 178),
('PUMA-RSX-001', 'Puma RS-X', 'puma-rs-x', 'Chunky retro sneaker with bold design and extreme comfort. RS (Running System) cushioning technology.', 110.00, 79.99, 7, 3, 'assets/images/products/PUMA-RSX-001.jpg', 0, 4.4, 89),
('NB-FUEL-001', 'New Balance FuelCell', 'new-balance-fuelcell', 'Performance running shoe with FuelCell foam for explosive speed and energy return.', 140.00, 119.99, 4, 4, 'assets/images/products/NB-FUEL-001.jpg', 0, 4.7, 56),
('RB-NANO-001', 'Reebok Nano X2', 'reebok-nano-x2', 'Cross-training shoe built for versatility and durability. Perfect for gym workouts.', 130.00, 99.99, 4, 5, 'assets/images/products/RB-NANO-001.jpg', 0, 4.6, 134),
('SK-GO-001', 'Skechers Go Walk', 'skechers-go-walk', 'Lightweight walking shoes with responsive cushioning and breathable mesh upper.', 70.00, 54.99, 4, 6, 'assets/images/products/SK-GO-001.jpg', 0, 4.4, 223),
('TB-PREMIUM-001', 'Timberland Premium', 'timberland-premium', 'Iconic waterproof leather boots with padded collar and durable construction.', 200.00, 169.99, 6, 7, 'assets/images/products/TB-PREMIUM-001.jpg', 1, 4.9, 145),
('CLK-ORIG-001', 'Clarks Originals', 'clarks-originals', 'Desert boot with suede upper and natural crepe sole. Timeless British design.', 140.00, 109.99, 6, 8, 'assets/images/products/CLK-ORIG-001.jpg', 0, 4.5, 98),
('NK-JORD-001', 'Air Jordan 1 Mid', 'air-jordan-1-mid', 'Iconic basketball silhouette with premium materials and legendary style.', 125.00, 109.99, 7, 1, 'assets/images/products/NK-JORD-001.jpg', 1, 4.9, 312),
('AD-ZX-001', 'Adidas ZX 750', 'adidas-zx-750', 'Retro runner with classic 80s design and modern comfort features.', 100.00, 79.99, 7, 2, 'assets/images/products/AD-ZX-001.jpg', 0, 4.3, 67),
('PUMA-FUTR-001', 'Puma Future Rider', 'puma-future-rider', 'Inspired by 80s jogging shoes with modern updates and bold colorways.', 90.00, 69.99, 5, 3, 'assets/images/products/PUMA-FUTR-001.jpg', 0, 4.4, 78),
('NK-FREE-001', 'Nike Free RN', 'nike-free-rn', 'Natural running feel with flexible outsole and lightweight construction.', 100.00, 79.99, 4, 1, 'assets/images/products/NK-FREE-001.jpg', 0, 4.5, 123);

-- ============================================
-- Insert Product Sizes (Inventory)
-- ============================================
INSERT IGNORE INTO `product_sizes` (`product_id`, `size_value`, `quantity`) VALUES
(1, '7', 15), (1, '8', 25), (1, '9', 30), (1, '10', 20), (1, '11', 10),
(2, '7', 10), (2, '8', 20), (2, '9', 25), (2, '10', 15), (2, '11', 8),
(3, '6', 12), (3, '7', 18), (3, '8', 22), (3, '9', 20), (3, '10', 10),
(4, '7', 20), (4, '8', 25), (4, '9', 30), (4, '10', 18), (4, '11', 12),
(5, '7', 15), (5, '8', 20), (5, '9', 25), (5, '10', 15), (5, '11', 8),
(6, '6', 10), (6, '7', 20), (6, '8', 25), (6, '9', 20), (6, '10', 10),
(7, '7', 12), (7, '8', 18), (7, '9', 20), (7, '10', 15), (7, '11', 8),
(8, '7', 10), (8, '8', 15), (8, '9', 18), (8, '10', 12), (8, '11', 6),
(9, '7', 25), (9, '8', 30), (9, '9', 35), (9, '10', 25), (9, '11', 15),
(10, '7', 20), (10, '8', 25), (10, '9', 30), (10, '10', 20), (10, '11', 12),
(11, '7', 15), (11, '8', 20), (11, '9', 25), (11, '10', 15), (11, '11', 8),
(12, '7', 10), (12, '8', 18), (12, '9', 22), (12, '10', 14), (12, '11', 6),
(13, '7', 12), (13, '8', 16), (13, '9', 20), (13, '10', 12), (13, '11', 5),
(14, '6', 15), (14, '7', 22), (14, '8', 28), (14, '9', 18), (14, '10', 8),
(15, '7', 8), (15, '8', 12), (15, '9', 15), (15, '10', 10), (15, '11', 5),
(16, '7', 10), (16, '8', 14), (16, '9', 16), (16, '10', 10), (16, '11', 4),
(17, '7', 20), (17, '8', 28), (17, '9', 32), (17, '10', 22), (17, '11', 12),
(18, '7', 14), (18, '8', 20), (18, '9', 24), (18, '10', 16), (18, '11', 8),
(19, '6', 10), (19, '7', 18), (19, '8', 22), (19, '9', 18), (19, '10', 8),
(20, '7', 18), (20, '8', 24), (20, '9', 28), (20, '10', 18), (20, '11', 10);

-- ============================================
-- Insert Admin User
-- Password: admin123 (hashed with bcrypt)
-- ============================================
INSERT IGNORE INTO `users` (`email`, `password_hash`, `full_name`, `role`, `status`) VALUES
('admin@solemate.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', 'active');

-- ============================================
-- Insert Sample Regular User (for testing)
-- Password: user123
-- ============================================
INSERT IGNORE INTO `users` (`email`, `password_hash`, `full_name`, `address`, `phone`, `role`, `status`) VALUES
('john.doe@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '123 Main Street, Windsor, ON N9A 1A1', '519-555-0123', 'user', 'active');

-- ============================================
-- Insert Sample Review (for product 1)
-- ============================================
INSERT IGNORE INTO `reviews` (`product_id`, `user_id`, `rating`, `title`, `comment`, `verified_purchase`, `status`) VALUES
(1, 2, 5, 'Amazing shoes!', 'The Nike Air Max 270 are incredibly comfortable. Highly recommend!', 1, 'approved');

-- ============================================
-- Insert Sample Order (for testing)
-- ============================================
INSERT IGNORE INTO `orders` (`user_id`, `order_number`, `subtotal`, `shipping_cost`, `tax_amount`, `total_amount`, `status`, `shipping_address`, `shipping_city`, `shipping_postal_code`, `payment_method`, `payment_status`) VALUES
(2, 'SOLE-' . DATE_FORMAT(NOW(), '%Y%m%d') . '-0001', 129.99, 0, 16.90, 146.89, 'delivered', '123 Main Street', 'Windsor', 'N9A 1A1', 'credit_card', 'paid');

-- Get the last inserted order ID
SET @order_id = LAST_INSERT_ID();

-- Insert order items
INSERT IGNORE INTO `order_items` (`order_id`, `product_id`, `product_name`, `size`, `quantity`, `price`) VALUES
(@order_id, 1, 'Nike Air Max 270', '9', 1, 129.99);

-- ============================================
-- VERIFICATION QUERIES
-- Run these to verify your installation
-- ============================================

-- Check total products (should be 20)
SELECT COUNT(*) AS total_products FROM products;

-- Check total categories (should be 7)
SELECT COUNT(*) AS total_categories FROM categories;

-- Check total brands (should be 8)
SELECT COUNT(*) AS total_brands FROM brands;

-- Check admin user (should return 1)
SELECT COUNT(*) AS admin_count FROM users WHERE role = 'admin';

-- Check all products with their stock
SELECT 
    p.product_id,
    p.name,
    p.sku,
    p.price,
    p.sale_price,
    COALESCE(SUM(ps.quantity), 0) AS total_stock
FROM products p
LEFT JOIN product_sizes ps ON p.product_id = ps.product_id
GROUP BY p.product_id
ORDER BY p.product_id;

-- ============================================
-- END OF SCHEMA
-- ============================================