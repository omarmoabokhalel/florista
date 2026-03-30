-- =============================================
-- FLORISTA - Luxury Flower Shop Database
-- MySQL Database for XAMPP
-- =============================================

CREATE DATABASE IF NOT EXISTS florista_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE florista_db;

-- =============================================
-- CATEGORIES TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    slug VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- PRODUCTS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    badge VARCHAR(50) DEFAULT NULL,
    featured TINYINT(1) DEFAULT 0,
    slug VARCHAR(200) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- =============================================
-- USERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('customer','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- ORDERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(20),
    shipping_address TEXT NOT NULL,
    city VARCHAR(100),
    notes TEXT,
    subtotal DECIMAL(10,2) NOT NULL,
    shipping DECIMAL(10,2) DEFAULT 0.00,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50) DEFAULT 'cash',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- =============================================
-- ORDER ITEMS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200) NOT NULL,
    product_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- =============================================
-- CONTACTS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =============================================
-- SAMPLE DATA
-- =============================================

-- Categories
INSERT INTO categories (name, description, slug, image) VALUES
('Roses', 'Classic and romantic roses for every occasion', 'roses', 'rose.jpg'),
('Bouquets', 'Hand-crafted mixed flower bouquets', 'bouquets', 'bouquet.jpg'),
('Orchids', 'Exotic and elegant orchid arrangements', 'orchids', 'orchid.jpg'),
('Sunflowers', 'Bright and cheerful sunflower collections', 'sunflowers', 'sunflower.jpg'),
('Wedding', 'Exquisite wedding flower arrangements', 'wedding', 'wedding.jpg'),
('Gift Sets', 'Premium flower and gift combinations', 'gift-sets', 'gift.jpg');

-- Products
INSERT INTO products (category_id, name, description, price, sale_price, stock, badge, featured, slug) VALUES
(1, 'Crimson Velvet Roses', 'A stunning arrangement of 24 deep crimson roses, symbolizing passionate love and eternal devotion. Each stem carefully selected for its velvety texture and rich color.', 299.00, NULL, 15, 'Bestseller', 1, 'crimson-velvet-roses'),
(1, 'White Purity Roses', '18 pristine white roses representing purity and new beginnings. Perfect for weddings, anniversaries, or simply to say "I love you" in the most elegant way.', 249.00, 199.00, 10, 'Sale', 1, 'white-purity-roses'),
(2, 'Garden Harmony Bouquet', 'A breathtaking mix of seasonal blooms including peonies, ranunculus, and garden roses. This lush bouquet captures the essence of a secret garden in full bloom.', 449.00, NULL, 8, 'New', 1, 'garden-harmony-bouquet'),
(2, 'Sunset Dream Bouquet', 'Warm tones of coral, peach, and gold flowers artfully arranged to capture the magic of a perfect sunset. Includes roses, gerberas, and spray carnations.', 350.00, NULL, 12, NULL, 1, 'sunset-dream-bouquet'),
(3, 'Purple Empress Orchid', 'A majestic purple Phalaenopsis orchid plant in a hand-crafted ceramic pot. Known to bloom for months, this living artwork transforms any space.', 399.00, NULL, 7, 'Premium', 1, 'purple-empress-orchid'),
(3, 'White Moon Orchid', 'Three elegant white orchid stems in a minimalist black pot. The epitome of sophisticated floral design, perfect for modern interiors.', 550.00, 450.00, 5, 'Sale', 0, 'white-moon-orchid'),
(4, 'Golden Sunshine Bundle', '12 large sunflowers bursting with golden energy and joy. Each flower hand-picked at peak bloom for maximum visual impact and longevity.', 199.00, NULL, 20, NULL, 1, 'golden-sunshine-bundle'),
(5, 'Bridal Dreams Arrangement', 'The ultimate wedding centerpiece featuring white peonies, garden roses, and cascading greenery. A timeless creation for your most special day.', 899.00, NULL, 5, 'Exclusive', 1, 'bridal-dreams-arrangement'),
(6, 'Luxury Rose & Chocolate Box', 'A curated gift box containing 12 red roses, premium Belgian chocolates, and a handwritten card. The perfect expression of love and appreciation.', 599.00, NULL, 10, 'Gift', 1, 'luxury-rose-chocolate-box'),
(2, 'Lavender Fields Bouquet', 'Inspired by the rolling lavender fields of Provence, this bouquet features fragrant lavender, purple lisianthus, and silver brunia.', 320.00, 280.00, 9, 'Sale', 0, 'lavender-fields-bouquet'),
(1, 'Blush Pink Roses', 'Twenty soft blush pink roses that whisper romance and tenderness. Wrapped in textured blush paper with a satin ribbon.', 280.00, NULL, 18, NULL, 0, 'blush-pink-roses'),
(4, 'Wild Meadow Mix', 'A wild and free arrangement of sunflowers, chamomile, and field flowers that brings the countryside to your doorstep.', 220.00, NULL, 15, 'Natural', 0, 'wild-meadow-mix');

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@florista.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');