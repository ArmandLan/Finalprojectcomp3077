-- Use your database
USE nyemazi_SoleMate;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    postal_code VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2),
    rating DECIMAL(3,1) DEFAULT 4.5,
    reviews INT DEFAULT 0,
    image VARCHAR(255),
    sale BOOLEAN DEFAULT FALSE,
    category VARCHAR(50),
    stock INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_number VARCHAR(50) UNIQUE,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    shipping_address TEXT,
    payment_method VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Newsletter subscribers table
CREATE TABLE IF NOT EXISTS subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample products
INSERT INTO products (name, brand, price, original_price, rating, reviews, image, sale, category, stock) VALUES
('Nike Air Max 270', 'Nike', 159.99, 199.99, 4.8, 234, 'NK-AIRMAX-001.jpg', TRUE, 'Nike', 15),
('Adidas Ultraboost 22', 'Adidas', 179.99, NULL, 4.9, 189, 'AD-ULTRA-001.jpg', FALSE, 'Adidas', 10),
('Puma Suede Classic', 'Puma', 69.99, 89.99, 4.7, 456, 'PUMA-SUEDE-001.jpg', TRUE, 'Puma', 25),
('New Balance 574', 'New Balance', 89.99, 109.99, 4.8, 312, 'NB-574-001.jpg', TRUE, 'New Balance', 18),
('Reebok Club C 85', 'Reebok', 79.99, NULL, 4.6, 178, 'RB-CLUB-001.jpg', FALSE, 'Reebok', 20),
('Skechers Memory Foam', 'Skechers', 74.99, 99.99, 4.7, 267, 'SK-MEMORY-001.jpg', TRUE, 'Skechers', 30),
('Timberland Earthkeepers', 'Timberland', 149.99, 189.99, 4.8, 145, 'TB-EARTH-001.jpg', TRUE, 'Timberland', 8),
('Clarks Desert Boot', 'Clarks', 129.99, NULL, 4.7, 398, 'CLK-DESERT-001.jpg', FALSE, 'Clarks', 12),
('Nike Air Force 1', 'Nike', 119.99, 139.99, 4.9, 567, 'NK-AIRF-001.jpg', TRUE, 'Nike', 22),
('Adidas Stan Smith', 'Adidas', 89.99, 109.99, 4.8, 423, 'AD-STAN-001.jpg', TRUE, 'Adidas', 16),
('Puma RS-X', 'Puma', 99.99, 129.99, 4.7, 234, 'PUMA-RSX-001.jpg', TRUE, 'Puma', 14),
('New Balance FuelCell', 'New Balance', 139.99, NULL, 4.8, 189, 'NB-FUEL-001.jpg', FALSE, 'New Balance', 11),
('Reebok Nano X2', 'Reebok', 129.99, 159.99, 4.8, 156, 'RB-NANO-001.jpg', TRUE, 'Reebok', 9),
('Skechers Go Walk', 'Skechers', 64.99, 84.99, 4.6, 345, 'SK-GO-001.jpg', TRUE, 'Skechers', 35),
('Timberland Premium', 'Timberland', 199.99, 249.99, 4.9, 278, 'TB-PREMIUM-001.jpg', TRUE, 'Timberland', 7),
('Clarks Originals', 'Clarks', 119.99, NULL, 4.7, 167, 'CLK-ORIG-001.jpg', FALSE, 'Clarks', 13),
('Air Jordan 1 Mid', 'Nike', 169.99, 199.99, 4.9, 789, 'NK-JORD-001.jpg', TRUE, 'Nike', 6),
('Adidas ZX 750', 'Adidas', 109.99, 129.99, 4.7, 234, 'AD-ZX-001.jpg', TRUE, 'Adidas', 17),
('Puma Future Rider', 'Puma', 84.99, 99.99, 4.6, 145, 'PUMA-FUTR-001.jpg', TRUE, 'Puma', 19),
('Nike Free RN', 'Nike', 99.99, 119.99, 4.7, 234, 'NK-FREE-001.jpg', TRUE, 'Nike', 21);

-- Create a test user (password is 'password123' - change this!)
INSERT INTO users (fullname, email, password) VALUES 
('Test User', 'test@solemate.com', '$2y$10$YourHashedPasswordHere');