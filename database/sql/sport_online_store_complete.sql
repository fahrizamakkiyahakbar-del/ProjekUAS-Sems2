-- ============================================================
-- SPORT ONLINE STORE - Complete Database Script
-- Database: sport_online_store
-- Simplified Schema with 6 Tables
-- ============================================================
-- Features:
--   - 6 Tables with 1:1 and 1:N relations
--   - 20+ records per table
--   - 3 Stored Procedures
--   - 3 Triggers
--   - 3 Indexes
--   - 3 Views (with JOINs)
--   - 2 MySQL Users (root + sport_user)
-- ============================================================

-- ============================================
-- SECTION 1: DATABASE & USER SETUP
-- ============================================
DROP DATABASE IF EXISTS sport_online_store;
CREATE DATABASE sport_online_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sport_online_store;

-- Create MySQL user: sport_user (limited privileges)
DROP USER IF EXISTS 'sport_user'@'localhost';
CREATE USER 'sport_user'@'localhost' IDENTIFIED BY 'sport123';
GRANT SELECT, INSERT, UPDATE, DELETE ON sport_online_store.* TO 'sport_user'@'localhost';
FLUSH PRIVILEGES;

-- Note: root user already exists in XAMPP MySQL (default: root@localhost with no password)

-- ============================================
-- SECTION 2: DDL - CREATE TABLES
-- ============================================

-- Table 1: users
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'customer') NOT NULL DEFAULT 'customer',
    phone VARCHAR(20) NULL,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 2: categories
CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT NULL,
    icon VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table 3: products
-- 1:N relation: categories -> products (one category has many products)
CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    category_id BIGINT UNSIGNED NOT NULL,
    sku VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table 4: product_images
-- 1:1 relation: products <-> product_images (one product has exactly one primary image)
CREATE TABLE product_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL UNIQUE,
    image_path VARCHAR(500) NOT NULL,
    is_primary BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_images_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table 5: orders
-- 1:N relation: users -> orders (one user has many orders)
CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    order_number VARCHAR(255) NOT NULL UNIQUE,
    status ENUM('pending', 'processing', 'shipped', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    shipping_address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table 6: order_items
-- 1:N relation: orders -> order_items (one order has many items)
-- 1:N relation: products -> order_items (one product appears in many order items)
CREATE TABLE order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ============================================
-- SECTION 3: DML - INSERT DATA (20+ per table)
-- ============================================

-- Insert 25 users
INSERT INTO users (name, email, password, role, phone) VALUES
('Admin User', 'admin@sportstore.com', SHA2('admin123', 256), 'admin', '081234567890'),
('Staff Dewi', 'dewi@sportstore.com', SHA2('staff123', 256), 'staff', '081234567891'),
('Budi Santoso', 'budi@gmail.com', SHA2('budi123', 256), 'customer', '081234567892'),
('Sari Indah', 'sari@gmail.com', SHA2('sari123', 256), 'customer', '081234567893'),
('Rudi Hartono', 'rudi@gmail.com', SHA2('rudi123', 256), 'customer', '081234567894'),
('Maya Putri', 'maya@gmail.com', SHA2('maya123', 256), 'customer', '081234567895'),
('Andi Wijaya', 'andi@gmail.com', SHA2('andi123', 256), 'customer', '081234567896'),
('Lisa Permata', 'lisa@gmail.com', SHA2('lisa123', 256), 'customer', '081234567897'),
('Doni Pratama', 'doni@gmail.com', SHA2('doni123', 256), 'customer', '081234567898'),
('Rina Sari', 'rina@gmail.com', SHA2('rina123', 256), 'customer', '081234567899'),
('Fajar Nugroho', 'fajar@gmail.com', SHA2('fajar123', 256), 'customer', '082345678900'),
('Nita Anggraini', 'nita@gmail.com', SHA2('nita123', 256), 'customer', '082345678901'),
('Hendra Kusuma', 'hendra@gmail.com', SHA2('hendra123', 256), 'customer', '082345678902'),
('Wulan Dari', 'wulan@gmail.com', SHA2('wulan123', 256), 'customer', '082345678903'),
('Yoga Aditya', 'yoga@gmail.com', SHA2('yoga123', 256), 'customer', '082345678904'),
('Tina Melati', 'tina@gmail.com', SHA2('tina123', 256), 'customer', '082345678905'),
('Arif Rahman', 'arif@gmail.com', SHA2('arif123', 256), 'customer', '082345678906'),
('Dina Lestari', 'dina@gmail.com', SHA2('dina123', 256), 'customer', '082345678907'),
('Riko Maulana', 'riko@gmail.com', SHA2('riko123', 256), 'customer', '082345678908'),
('Sinta Dewi', 'sinta@gmail.com', SHA2('sinta123', 256), 'customer', '082345678909'),
('Bagus Setiawan', 'bagus@gmail.com', SHA2('bagus123', 256), 'customer', '083456789010'),
('Citra Ayu', 'citra@gmail.com', SHA2('citra123', 256), 'customer', '083456789011'),
('Eko Prasetyo', 'eko@gmail.com', SHA2('eko123', 256), 'customer', '083456789012'),
('Fitri Handayani', 'fitri@gmail.com', SHA2('fitri123', 256), 'customer', '083456789013'),
('Gilang Permana', 'gilang@gmail.com', SHA2('gilang123', 256), 'customer', '083456789014');

-- Insert 22 categories
INSERT INTO categories (name, description, icon) VALUES
('Running Shoes', 'Sepatu lari untuk semua jenis terrain', 'heroicon-o-running'),
('Basketball Shoes', 'Sepatu basket dengan teknologi terdepan', 'heroicon-o-basketball'),
('Football Shoes', 'Sepatu football untuk performa maksimal', 'heroicon-o-football'),
('Training Shoes', 'Sepatu training multifungsi', 'heroicon-o-dumbbell'),
('Casual Sneakers', 'Sepatu casual untuk everyday style', 'heroicon-o-walk'),
('Running Apparel', 'Pakaian lari ringan dan breathable', 'heroicon-o-shirt'),
('Basketball Apparel', 'Pakaian basket profesional', 'heroicon-o-shirt'),
('Football Apparel', 'Pakaian football dan jersey', 'heroicon-o-shirt'),
('Training Apparel', 'Pakaian training dan gym wear', 'heroicon-o-shirt'),
('Casual Apparel', 'Pakaian casual sporty style', 'heroicon-o-shirt'),
('Sports Bags', 'Tas olahraga untuk gear Anda', 'heroicon-o-bag'),
('Gym Equipment', 'Alat gym dan fitness', 'heroicon-o-dumbbell'),
('Running Accessories', 'Aksesoris lari dan marathon', 'heroicon-o-watch'),
('Basketball Accessories', 'Aksesoris basket', 'heroicon-o-ball'),
('Football Accessories', 'Aksesoris football', 'heroicon-o-shoe'),
('Training Accessories', 'Aksesoris training dan gym', 'heroicon-o-watch'),
('Swimwear', 'Pakaian renang profesional', 'heroicon-o-swim'),
('Cycling Gear', 'Gear dan apparel cycling', 'heroicon-o-bike'),
('Yoga Equipment', 'Alat dan apparel yoga', 'heroicon-o-yoga'),
('Outdoor Gear', 'Gear outdoor dan hiking', 'heroicon-o-mountain'),
('Badminton Equipment', 'Alat badminton dan racket', 'heroicon-o-badminton'),
('Volleyball Equipment', 'Alat volleyball', 'heroicon-o-volleyball');

-- Insert 30 products
INSERT INTO products (name, description, price, stock, category_id, sku) VALUES
('Sepatu Lari Nova', 'Sepatu lari ringan dengan cushioning responsif untuk performa maksimal', 450000, 50, 1, 'SP-LR-001'),
('Sepatu Futsal Speeda', 'Sepatu futsal dengan outsole anti-slip untuk grip maksimal di court', 350000, 40, 3, 'SP-FS-002'),
('Running Shirt Quick Dry', 'Kaus running breathable dengan quick-dry technology untuk kenyamanan', 180000, 80, 6, 'AP-RS-003'),
('Compression Pants', 'Celana compression untuk training dan recovery dengan support optimal', 250000, 60, 9, 'AP-CP-004'),
('Baju Renang Wanita', 'Baju renang wanita chlorine-resistant dengan desain sporty modern', 200000, 45, 17, 'SW-BR-005'),
('Kacamata Renang Anti Kabut', 'Kacamata renang anti-fog dengan UV protection untuk visibilitas optimal', 85000, 70, 17, 'SW-KR-006'),
('Bola Basket Ukuran 7', 'Bola basket official size 7 dengan rubber grip untuk kontrol maksimal', 150000, 100, 14, 'AC-BB-007'),
('Bola Futsal Ukuran 4', 'Bola futsal official size 4 hand-stitched untuk durabilitas premium', 120000, 90, 15, 'AC-BF-008'),
('Shin Guard', 'Shin guard football lightweight dengan ankle protection untuk safety', 95000, 55, 15, 'AC-SG-009'),
('Protector Elbow', 'Protector elbow basket dengan padding EVA untuk perlindungan saat dunk', 75000, 65, 14, 'AC-PE-010'),
('Dumbbell Set 10kg', 'Dumbbell set 10kg rubber coated anti-slip untuk latihan strength', 350000, 30, 12, 'GM-DB-011'),
('Treadmill Elektrik 3.5HP', 'Treadmill elektrik 3.5HP dengan LCD monitor dan program workout', 4500000, 10, 12, 'GM-TR-012'),
('Yoga Mat Premium 6mm', 'Yoga mat premium 6mm anti-slip TPE material untuk stabilitas', 180000, 75, 19, 'YG-MT-013'),
('Yoga Block EVA', 'Yoga block EVA foam density medium untuk support posisi', 75000, 50, 19, 'YG-BK-014'),
('Yoga Strap 2.4m', 'Yoga strap 2.4m cotton adjustable D-ring untuk fleksibilitas', 55000, 60, 19, 'YG-ST-015'),
('Skipping Rope Digital', 'Skipping rope digital dengan counter LCD untuk tracking workout', 120000, 45, 16, 'AC-SR-016'),
('Wristband Sport', 'Wristband sport sweat-absorbent unisex untuk comfort saat workout', 45000, 120, 13, 'AC-WB-017'),
('Botol Minum Stainless 1L', 'Botol minum stainless 1L insulated double-wall untuk hidration', 95000, 85, 13, 'AC-BM-018'),
('Protein Bar (12 pcs)', 'Protein bar 12 pcs high-protein low-sugar untuk recovery optimal', 180000, 100, 16, 'AC-PB-019'),
('Isotonik Drink Powder', 'Isotonik drink powder untuk replenishment elektrolit saat workout', 65000, 150, 16, 'AC-ID-020');

-- Insert 20 product_images (1:1 with products - each product has exactly one image)
INSERT INTO product_images (product_id, image_path, is_primary) VALUES
(1, 'product-images/Sepatu Lari Nova.jpg', TRUE),
(2, 'product-images/Sepatu Futsal Speeda.jpg', TRUE),
(3, 'product-images/Running Shirt Quick Dry.jpg', TRUE),
(4, 'product-images/Compression Pants.jpg', TRUE),
(5, 'product-images/Baju Renang Wanita.jpg', TRUE),
(6, 'product-images/Kacamata Renang Anti Kabut.jpg', TRUE),
(7, 'product-images/Bola Basket Ukuran 7.jpg', TRUE),
(8, 'product-images/Bola Futsal Ukuran 4.jpg', TRUE),
(9, 'product-images/Shin Guard.jpg', TRUE),
(10, 'product-images/Protector Elbow.jpg', TRUE),
(11, 'product-images/Dumbbell Set 10kg.jpg', TRUE),
(12, 'product-images/Treadmill Elektrik 3.5HP.webp', TRUE),
(13, 'product-images/Yoga Mat Premium 6mm.jpg', TRUE),
(14, 'product-images/Yoga Block EVA.jpg', TRUE),
(15, 'product-images/Yoga Strap 2.4m.jpg', TRUE),
(16, 'product-images/Skipping Rope Digital.jpg', TRUE),
(17, 'product-images/Wristband Sport.jpg', TRUE),
(18, 'product-images/Botol Minum Stainless 1L.jpg', TRUE),
(19, 'product-images/Protein Bar (12 pcs).jpg', TRUE),
(20, 'product-images/Isotonik Drink Powder.jpg', TRUE);

-- Insert 25 orders
INSERT INTO orders (user_id, order_number, status, total_amount, shipping_address, phone) VALUES
(3, 'ORD-6284A001', 'completed', 540000, 'Jl. Merdeka No. 10, Jakarta Selatan', '081234567892'),
(4, 'ORD-6284A002', 'completed', 470000, 'Jl. Sudirman No. 15, Jakarta Pusat', '081234567893'),
(5, 'ORD-6284A003', 'shipped', 235000, 'Jl. Thamrin No. 20, Jakarta Barat', '081234567894'),
(6, 'ORD-6284A004', 'processing', 350000, 'Jl. Gatot Subroto No. 5, Jakarta Timur', '081234567895'),
(7, 'ORD-6284A005', 'pending', 245000, 'Jl. Rasuna Said No. 8, Jakarta Selatan', '081234567896'),
(3, 'ORD-6284A006', 'completed', 630000, 'Jl. Merdeka No. 10, Jakarta Selatan', '081234567892'),
(8, 'ORD-6284A007', 'shipped', 360000, 'Jl. Casablanca No. 3, Jakarta Selatan', '081234567898'),
(9, 'ORD-6284A008', 'pending', 315000, 'Jl. Tanah Abang No. 7, Jakarta Pusat', '081234567899'),
(10, 'ORD-6284A009', 'completed', 385000, 'Jl. Bendungan Hilir No. 22, Jakarta Pusat', '082345678901'),
(11, 'ORD-6284A010', 'processing', 285000, 'Jl. Kelapa Gading No. 6, Jakarta Utara', '082345678902'),
(12, 'ORD-6284A011', 'shipped', 170000, 'Jl. Kemang No. 14, Jakarta Selatan', '082345678903'),
(13, 'ORD-6284A012', 'completed', 75000, 'Jl. Pondok Indah No. 9, Jakarta Selatan', '082345678904'),
(14, 'ORD-6284A013', 'processing', 470000, 'Jl. Menteng No. 11, Jakarta Pusat', '082345678905'),
(15, 'ORD-6284A014', 'shipped', 700000, 'Jl. Cikini No. 4, Jakarta Pusat', '082345678906'),
(16, 'ORD-6284A015', 'completed', 435000, 'Jl. Tebet No. 16, Jakarta Selatan', '082345678907'),
(17, 'ORD-6284A016', 'pending', 450000, 'Jl. Cawang No. 8, Jakarta Timur', '082345678908'),
(18, 'ORD-6284A017', 'completed', 455000, 'Jl. Kebayoran No. 13, Jakarta Selatan', '082345678909'),
(19, 'ORD-6284A018', 'shipped', 270000, 'Jl. Pejaten No. 2, Jakarta Selatan', '083456789010'),
(20, 'ORD-6284A019', 'pending', 310000, 'Jl. Pasar Baru No. 5, Jakarta Pusat', '083456789011'),
(21, 'ORD-6284A020', 'completed', 200000, 'Jl. Ancol No. 19, Jakarta Utara', '083456789012'),
(22, 'ORD-6284A021', 'processing', 345000, 'Jl. Rawamangun No. 7, Jakarta Timur', '083456789013'),
(23, 'ORD-6284A022', 'cancelled', 4500000, 'Jl. Senayan No. 18, Jakarta Selatan', '082345678900'),
(4, 'ORD-6284A023', 'completed', 225000, 'Jl. Sudirman No. 15, Jakarta Pusat', '081234567893'),
(24, 'ORD-6284A024', 'shipped', 150000, 'Jl. Mangga Dua No. 3, Jakarta Utara', '083456789014'),
(25, 'ORD-6284A025', 'pending', 120000, 'Jl. Green Garden No. 8, Jakarta Barat', '083456789015');

-- Insert 42 order_items
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 1, 450000),
(1, 17, 2, 45000),
(2, 2, 1, 350000),
(2, 8, 1, 120000),
(3, 13, 1, 180000),
(3, 15, 1, 55000),
(4, 11, 1, 350000),
(5, 7, 1, 150000),
(5, 18, 1, 95000),
(6, 1, 1, 450000),
(6, 3, 1, 180000),
(7, 19, 2, 180000),
(8, 16, 1, 120000),
(8, 20, 3, 65000),
(9, 4, 1, 250000),
(9, 17, 3, 45000),
(10, 5, 1, 200000),
(10, 6, 1, 85000),
(11, 9, 1, 95000),
(11, 10, 1, 75000),
(12, 14, 1, 75000),
(13, 11, 1, 350000),
(13, 16, 1, 120000),
(14, 2, 2, 350000),
(15, 13, 2, 180000),
(15, 14, 1, 75000),
(16, 1, 1, 450000),
(17, 3, 2, 180000),
(17, 18, 1, 95000),
(18, 7, 1, 150000),
(18, 8, 1, 120000),
(19, 19, 1, 180000),
(19, 20, 2, 65000),
(20, 5, 1, 200000),
(21, 4, 1, 250000),
(21, 9, 1, 95000),
(22, 12, 1, 4500000),
(23, 3, 1, 180000),
(23, 17, 1, 45000),
(24, 10, 2, 75000),
(25, 15, 1, 55000),
(25, 20, 1, 65000);


-- ============================================
-- SECTION 4: INDEXES (minimum 3)
-- ============================================

-- Index 1: Composite index on orders for filtering by status + user
CREATE INDEX idx_orders_status_user ON orders(status, user_id);

-- Index 2: Composite index on products for category + price sorting
CREATE INDEX idx_products_category_price ON products(category_id, price);

-- Index 3: Index on order_items for fast lookup by product_id (sales reporting)
CREATE INDEX idx_order_items_product ON order_items(product_id);


-- ============================================
-- SECTION 5: VIEWS (minimum 3, with JOINs)
-- ============================================

-- View 1: Product catalog with category and image
CREATE VIEW vw_product_catalog AS
SELECT
    p.id AS product_id,
    p.name AS product_name,
    p.description,
    p.price,
    p.stock,
    p.sku,
    c.name AS category_name,
    c.icon AS category_icon,
    pi.image_path
FROM products p
INNER JOIN categories c ON p.category_id = c.id
INNER JOIN product_images pi ON pi.product_id = p.id;

-- View 2: Order details with user, items, and product info
CREATE VIEW vw_order_details AS
SELECT
    o.id AS order_id,
    o.order_number,
    o.status,
    o.total_amount,
    o.shipping_address,
    o.phone,
    u.name AS customer_name,
    u.email AS customer_email,
    oi.quantity,
    oi.price AS item_price,
    p.name AS product_name,
    (oi.quantity * oi.price) AS subtotal
FROM orders o
INNER JOIN users u ON o.user_id = u.id
INNER JOIN order_items oi ON oi.order_id = o.id
INNER JOIN products p ON oi.product_id = p.id;

-- View 3: Sales summary per product (aggregation)
CREATE VIEW vw_product_sales_summary AS
SELECT
    p.id AS product_id,
    p.name AS product_name,
    c.name AS category_name,
    p.price AS unit_price,
    COALESCE(SUM(oi.quantity), 0) AS total_sold,
    COALESCE(SUM(oi.quantity * oi.price), 0) AS total_revenue,
    p.stock AS remaining_stock
FROM products p
INNER JOIN categories c ON p.category_id = c.id
LEFT JOIN order_items oi ON oi.product_id = p.id
LEFT JOIN orders o ON oi.order_id = o.id AND o.status != 'cancelled'
GROUP BY p.id, p.name, c.name, p.price, p.stock;


-- ============================================
-- SECTION 6: STORED PROCEDURES (minimum 3)
-- ============================================

-- SP 1: Create a new order with items (transaction-based)
DELIMITER //
CREATE PROCEDURE sp_create_order(
    IN p_user_id BIGINT UNSIGNED,
    IN p_shipping_address TEXT,
    IN p_phone VARCHAR(20),
    IN p_product_ids JSON,
    IN p_quantities JSON,
    IN p_prices JSON
)
BEGIN
    DECLARE v_order_id BIGINT UNSIGNED;
    DECLARE v_order_number VARCHAR(255);
    DECLARE v_total DECIMAL(12,2);
    DECLARE v_i INT;
    DECLARE v_count INT;
    DECLARE v_product_id BIGINT UNSIGNED;
    DECLARE v_quantity INT;
    DECLARE v_price DECIMAL(10,2);

    SET v_total = 0;
    SET v_i = 0;
    SET v_count = JSON_LENGTH(p_product_ids);

    -- Calculate total
    WHILE v_i < v_count DO
        SET v_quantity = JSON_EXTRACT(p_quantities, CONCAT('$[', v_i, ']'));
        SET v_price = JSON_EXTRACT(p_prices, CONCAT('$[', v_i, ']'));
        SET v_total = v_total + (v_quantity * v_price);
        SET v_i = v_i + 1;
    END WHILE;

    -- Generate order number
    SET v_order_number = CONCAT('ORD-', UPPER(SUBSTRING(UUID(), 1, 8)));

    START TRANSACTION;

    -- Create order
    INSERT INTO orders (user_id, order_number, status, total_amount, shipping_address, phone, created_at)
    VALUES (p_user_id, v_order_number, 'pending', v_total, p_shipping_address, p_phone, NOW());

    SET v_order_id = LAST_INSERT_ID();

    -- Create order items
    SET v_i = 0;
    WHILE v_i < v_count DO
        SET v_product_id = JSON_EXTRACT(p_product_ids, CONCAT('$[', v_i, ']'));
        SET v_quantity = JSON_EXTRACT(p_quantities, CONCAT('$[', v_i, ']'));
        SET v_price = JSON_EXTRACT(p_prices, CONCAT('$[', v_i, ']'));

        INSERT INTO order_items (order_id, product_id, quantity, price, created_at)
        VALUES (v_order_id, v_product_id, v_quantity, v_price, NOW());

        SET v_i = v_i + 1;
    END WHILE;

    COMMIT;

    SELECT v_order_id AS order_id, v_order_number AS order_number, v_total AS total_amount;
END //
DELIMITER ;

-- SP 2: Get products by category with stock info
DELIMITER //
CREATE PROCEDURE sp_get_products_by_category(
    IN p_category_id BIGINT UNSIGNED,
    IN p_limit INT,
    IN p_offset INT
)
BEGIN
    SELECT
        p.id,
        p.name,
        p.description,
        p.price,
        p.stock,
        p.sku,
        c.name AS category_name,
        pi.image_path,
        CASE
            WHEN p.stock > 20 THEN 'In Stock'
            WHEN p.stock > 0 THEN 'Low Stock'
            ELSE 'Out of Stock'
        END AS stock_status
    FROM products p
    INNER JOIN categories c ON p.category_id = c.id
    INNER JOIN product_images pi ON pi.product_id = p.id
    WHERE p.category_id = p_category_id
    ORDER BY p.price ASC
    LIMIT p_limit OFFSET p_offset;
END //
DELIMITER ;

-- SP 3: Update order status with validation
DELIMITER //
CREATE PROCEDURE sp_update_order_status(
    IN p_order_id BIGINT UNSIGNED,
    IN p_new_status VARCHAR(20)
)
BEGIN
    DECLARE v_current_status VARCHAR(20);
    DECLARE v_error_msg VARCHAR(255);

    -- Get current status
    SELECT status INTO v_current_status FROM orders WHERE id = p_order_id;

    IF v_current_status IS NULL THEN
        SET v_error_msg = CONCAT('Order ID ', p_order_id, ' not found');
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = v_error_msg;
    END IF;

    -- Validate status transition
    IF v_current_status = 'completed' AND p_new_status != 'completed' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cannot change status of a completed order';
    END IF;

    IF v_current_status = 'cancelled' AND p_new_status != 'cancelled' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cannot change status of a cancelled order';
    END IF;

    IF p_new_status NOT IN ('pending', 'processing', 'shipped', 'completed', 'cancelled') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Invalid status value';
    END IF;

    -- Update the order status
    UPDATE orders SET status = p_new_status, updated_at = NOW() WHERE id = p_order_id;

    SELECT CONCAT('Order ', p_order_id, ' status updated from ', v_current_status, ' to ', p_new_status) AS result;
END //
DELIMITER ;


-- ============================================
-- SECTION 7: TRIGGERS (minimum 3)
-- ============================================

-- Trigger 1: After inserting an order_item, decrease product stock
DELIMITER //
CREATE TRIGGER trg_after_order_item_insert
AFTER INSERT ON order_items
FOR EACH ROW
BEGIN
    UPDATE products
    SET stock = stock - NEW.quantity,
        updated_at = NOW()
    WHERE id = NEW.product_id;

    -- Prevent negative stock
    IF (SELECT stock FROM products WHERE id = NEW.product_id) < 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Insufficient stock for this product';
    END IF;
END //
DELIMITER ;

-- Trigger 2: After order status changes to 'cancelled', restore product stock
DELIMITER //
CREATE TRIGGER trg_after_order_cancelled
AFTER UPDATE ON orders
FOR EACH ROW
BEGIN
    IF NEW.status = 'cancelled' AND OLD.status != 'cancelled' THEN
        UPDATE products p
        INNER JOIN order_items oi ON oi.product_id = p.id
        SET p.stock = p.stock + oi.quantity,
            p.updated_at = NOW()
        WHERE oi.order_id = NEW.id;
    END IF;
END //
DELIMITER ;

-- Trigger 3: Before deleting a product, log the deletion info (prevent if product has active orders)
DELIMITER //
CREATE TRIGGER trg_before_product_delete
BEFORE DELETE ON products
FOR EACH ROW
BEGIN
    DECLARE v_active_orders INT;

    SELECT COUNT(*) INTO v_active_orders
    FROM order_items oi
    INNER JOIN orders o ON oi.order_id = o.id
    WHERE oi.product_id = OLD.id
    AND o.status IN ('pending', 'processing', 'shipped');

    IF v_active_orders > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Cannot delete product with active orders. Cancel or complete the orders first.';
    END IF;
END //
DELIMITER ;


-- ============================================
-- SECTION 8: VERIFICATION QUERIES
-- ============================================

-- Count records per table
SELECT 'users' AS table_name, COUNT(*) AS record_count FROM users
UNION ALL SELECT 'categories', COUNT(*) FROM categories
UNION ALL SELECT 'products', COUNT(*) FROM products
UNION ALL SELECT 'product_images', COUNT(*) FROM product_images
UNION ALL SELECT 'orders', COUNT(*) FROM orders
UNION ALL SELECT 'order_items', COUNT(*) FROM order_items;

-- Test View 1
SELECT * FROM vw_product_catalog LIMIT 5;

-- Test View 2
SELECT * FROM vw_order_details LIMIT 5;

-- Test View 3
SELECT * FROM vw_product_sales_summary LIMIT 5;

-- Test SP 2
CALL sp_get_products_by_category(1, 5, 0);

-- Show indexes
SHOW INDEX FROM orders;
SHOW INDEX FROM products;
SHOW INDEX FROM order_items;

-- Show triggers
SHOW TRIGGERS;

-- Show stored procedures
SHOW PROCEDURE STATUS WHERE Db = 'sport_online_store';

-- Show views
SHOW FULL TABLES WHERE Table_type = 'VIEW';

-- Show users
SELECT User, Host FROM mysql.user WHERE User IN ('root', 'sport_user');
