-- Database: toko_komputer
CREATE DATABASE IF NOT EXISTS toko_komputer;
USE toko_komputer;

-- Table: Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE
);

-- Table: Products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(12, 2) NOT NULL,
    stock INT DEFAULT 0,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Table: Orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(12, 2) NOT NULL,
    status ENUM('pending', 'paid', 'shipped', 'completed', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Table: Order Items
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Seed Data: Categories
INSERT IGNORE INTO categories (name, slug) VALUES 
('Komponen PC', 'komponen-pc'),
('Laptop', 'laptop'),
('Monitor', 'monitor'),
('Peripherals', 'peripherals'),
('Storage', 'storage');

-- Seed Data: Products
INSERT IGNORE INTO products (category_id, name, description, price, stock, image_url) VALUES 
(1, 'Intel Core i9-14900K', 'Processor Intel Gen 14th, 24 Cores, up to 6.0 GHz.', 9500000, 10, 'https://placehold.co/400x400/png?text=Intel+i9'),
(1, 'NVIDIA GeForce RTX 4090', 'Kartu grafis gaming ultimate, 24GB GDDR6X.', 28000000, 5, 'https://placehold.co/400x400/png?text=RTX+4090'),
(2, 'ASUS ROG Zephyrus G14', 'Laptop Gaming Ultra Slim, Ryzen 9, RTX 4060.', 24000000, 8, 'https://placehold.co/400x400/png?text=ROG+G14'),
(3, 'LG UltraGear 27GP850', 'Monitor Gaming 27 inch Nano IPS, 165Hz, QHD.', 5500000, 15, 'https://placehold.co/400x400/png?text=LG+Monitor'),
(4, 'Logitech G Pro X Superlight', 'Mouse Gaming Wireless super ringan.', 1800000, 20, 'https://placehold.co/400x400/png?text=G+Pro+X'),
(5, 'Samsung 990 PRO 2TB', 'SSD NVMe M.2 Gen 4, Read speed up to 7450MB/s.', 2800000, 25, 'https://placehold.co/400x400/png?text=Samsung+990'),
(1, 'AMD Ryzen 7 7800X3D', 'Processor Gaming Terbaik, 3D V-Cache.', 7200000, 12, 'https://placehold.co/400x400/png?text=Ryzen+7');
