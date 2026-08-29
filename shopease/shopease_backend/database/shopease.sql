CREATE DATABASE IF NOT EXISTS shopease_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shopease_db;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30),
 password VARCHAR(255) NOT NULL,
 profile_image VARCHAR(255) DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT NULL,
 name VARCHAR(200) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL,
 old_price DECIMAL(10,2) DEFAULT NULL,
 rating DECIMAL(2,1) DEFAULT 0,
 stock INT DEFAULT 0,
 image VARCHAR(500),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE addresses (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 full_name VARCHAR(120) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 address TEXT NOT NULL,
 city VARCHAR(100) NOT NULL,
 state VARCHAR(100) NOT NULL,
 pincode VARCHAR(20) NOT NULL,
 is_default TINYINT(1) DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE wishlists (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 product_id INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_wish(user_id,product_id),
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 order_number VARCHAR(50) NOT NULL UNIQUE,
 total_amount DECIMAL(10,2) NOT NULL,
 discount DECIMAL(10,2) DEFAULT 0,
 delivery_charge DECIMAL(10,2) DEFAULT 0,
 payment_method VARCHAR(50) NOT NULL,
 status ENUM('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
 shipping_name VARCHAR(120),
 email VARCHAR(190),
 phone VARCHAR(30),
 address TEXT,
 city VARCHAR(100),
 state VARCHAR(100),
 pincode VARCHAR(20),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 product_id INT,
 product_name VARCHAR(200),
 price DECIMAL(10,2) NOT NULL,
 quantity INT NOT NULL,
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE SET NULL
);

CREATE TABLE reviews (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT,
 product_id INT,
 rating INT NOT NULL,
 comment TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT IGNORE INTO categories(name) VALUES
('Electronics'),('Fashion'),('Shoes'),('Beauty'),('Home & Kitchen'),('Accessories'),('Sports');

INSERT INTO products(category_id,name,description,price,old_price,rating,stock,image)
SELECT c.id,'AeroPods Pro Wireless Earbuds','Premium wireless earbuds with rich sound and clear calls.',2499,3999,4.6,18,'https://images.unsplash.com/photo-1606220945770-b5b6c2c55bf1?auto=format&fit=crop&w=700&q=80' FROM categories c WHERE c.name='Electronics'
AND NOT EXISTS(SELECT 1 FROM products WHERE name='AeroPods Pro Wireless Earbuds');

INSERT INTO products(category_id,name,description,price,old_price,rating,stock,image)
SELECT c.id,'Nova X Smart Watch','Modern smart watch with fitness tracking and notifications.',3299,4999,4.5,12,'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=700&q=80' FROM categories c WHERE c.name='Electronics'
AND NOT EXISTS(SELECT 1 FROM products WHERE name='Nova X Smart Watch');

INSERT INTO products(category_id,name,description,price,old_price,rating,stock,image)
SELECT c.id,'Urban Classic Hoodie','Soft everyday hoodie with a clean streetwear design.',1299,1899,4.7,30,'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=700&q=80' FROM categories c WHERE c.name='Fashion'
AND NOT EXISTS(SELECT 1 FROM products WHERE name='Urban Classic Hoodie');

INSERT INTO products(category_id,name,description,price,old_price,rating,stock,image)
SELECT c.id,'StreetFlex Running Shoes','Lightweight running shoes with responsive cushioning.',2199,3299,4.6,16,'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=80' FROM categories c WHERE c.name='Shoes'
AND NOT EXISTS(SELECT 1 FROM products WHERE name='StreetFlex Running Shoes');

INSERT INTO products(category_id,name,description,price,old_price,rating,stock,image)
SELECT c.id,'GlowCare Skincare Set','Daily skincare collection for a fresh, hydrated routine.',1499,2199,4.4,20,'https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?auto=format&fit=crop&w=700&q=80' FROM categories c WHERE c.name='Beauty'
AND NOT EXISTS(SELECT 1 FROM products WHERE name='GlowCare Skincare Set');

INSERT INTO products(category_id,name,description,price,old_price,rating,stock,image)
SELECT c.id,'BrewMaster Coffee Maker','Easy-to-use coffee maker for fresh coffee at home.',3499,4599,4.6,9,'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?auto=format&fit=crop&w=700&q=80' FROM categories c WHERE c.name='Home & Kitchen'
AND NOT EXISTS(SELECT 1 FROM products WHERE name='BrewMaster Coffee Maker');

INSERT INTO products(category_id,name,description,price,old_price,rating,stock,image)
SELECT c.id,'Metro Leather Backpack','Spacious everyday backpack with organized storage.',1899,2799,4.7,14,'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=700&q=80' FROM categories c WHERE c.name='Accessories'
AND NOT EXISTS(SELECT 1 FROM products WHERE name='Metro Leather Backpack');

INSERT INTO products(category_id,name,description,price,old_price,rating,stock,image)
SELECT c.id,'ProFit Yoga Mat','Non-slip fitness mat for yoga and home workouts.',899,1299,4.6,27,'https://images.unsplash.com/photo-1592432678016-e910b452f9a2?auto=format&fit=crop&w=700&q=80' FROM categories c WHERE c.name='Sports'
AND NOT EXISTS(SELECT 1 FROM products WHERE name='ProFit Yoga Mat');
