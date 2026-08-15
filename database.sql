-- =====================================================
-- Q SCENTS - Luxury Fragrances E-Commerce Database
-- =====================================================
-- Run this whole file in phpMyAdmin (Import) OR via the
-- SQL tab. It will create the database, tables, sample
-- data, indexes, views, stored procedures and a default
-- admin user.
-- =====================================================

DROP DATABASE IF EXISTS qscents;
CREATE DATABASE qscents CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qscents;

-- =====================================================
-- TABLES
-- =====================================================

CREATE TABLE users (
    user_id    INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    contact    VARCHAR(15),
    password   VARCHAR(255) NOT NULL,
    gender     ENUM('Male','Female','Other') DEFAULT 'Other',
    role       ENUM('admin','customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    category_id   INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE products (
    product_id  INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    brand       VARCHAR(100),
    description TEXT,
    price       DECIMAL(10,2) NOT NULL,
    stock       INT DEFAULT 0,
    image_url   VARCHAR(500),
    category_id INT,
    created_at  DATE DEFAULT (CURRENT_DATE),
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
);

CREATE TABLE orders (
    order_id        INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT,
    order_date      DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount    DECIMAL(10,2) NOT NULL,
    payment_method  VARCHAR(50) DEFAULT 'cod',
    status          ENUM('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    shipping_address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE order_details (
    order_detail_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id        INT,
    product_id      INT,
    quantity        INT NOT NULL,
    price           DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(order_id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- =====================================================
-- INDEXES (performance optimisation)
-- =====================================================

CREATE INDEX idx_product_name ON products(name);
CREATE INDEX idx_product_category ON products(category_id);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_date ON orders(order_date);
CREATE INDEX idx_users_email ON users(email);

-- =====================================================
-- VIEWS (reusable queries)
-- =====================================================

CREATE OR REPLACE VIEW product_view AS
SELECT p.product_id, p.name, p.brand, p.description, p.price, p.stock,
       p.image_url, p.created_at, c.category_id, c.category_name,
       CASE
           WHEN p.price >= 5000 THEN 'Premium'
           WHEN p.price BETWEEN 3000 AND 4999 THEN 'Mid Range'
           ELSE 'Budget'
       END AS price_tier
FROM products p
LEFT JOIN categories c ON p.category_id = c.category_id;

CREATE OR REPLACE VIEW order_summary_view AS
SELECT o.order_id, o.order_date, o.total_amount, o.status, o.payment_method,
       u.user_id, u.username, u.email,
       COUNT(od.order_detail_id) AS item_count,
       SUM(od.quantity) AS total_qty
FROM orders o
INNER JOIN users u ON o.user_id = u.user_id
LEFT JOIN order_details od ON o.order_id = od.order_id
GROUP BY o.order_id, o.order_date, o.total_amount, o.status, o.payment_method,
         u.user_id, u.username, u.email;

-- =====================================================
-- STORED PROCEDURES
-- =====================================================

DELIMITER $$

DROP PROCEDURE IF EXISTS GetMonthlySales $$
CREATE PROCEDURE GetMonthlySales()
BEGIN
    SELECT MONTH(order_date) AS month_num,
           MONTHNAME(order_date) AS month_name,
           YEAR(order_date) AS year,
           COUNT(*) AS total_orders,
           SUM(total_amount) AS total_sales
    FROM orders
    GROUP BY YEAR(order_date), MONTH(order_date), MONTHNAME(order_date)
    ORDER BY YEAR(order_date), MONTH(order_date);
END $$

DROP PROCEDURE IF EXISTS GetTopProducts $$
CREATE PROCEDURE GetTopProducts(IN limit_count INT)
BEGIN
    SELECT p.product_id, p.name, p.brand, p.price, p.image_url,
           SUM(od.quantity) AS total_sold,
           SUM(od.quantity * od.price) AS revenue
    FROM order_details od
    INNER JOIN products p ON od.product_id = p.product_id
    GROUP BY p.product_id, p.name, p.brand, p.price, p.image_url
    ORDER BY total_sold DESC
    LIMIT limit_count;
END $$

DROP PROCEDURE IF EXISTS GetUserOrders $$
CREATE PROCEDURE GetUserOrders(IN uid INT)
BEGIN
    SELECT * FROM order_summary_view WHERE user_id = uid ORDER BY order_date DESC;
END $$

DELIMITER ;

-- =====================================================
-- SAMPLE DATA
-- =====================================================

INSERT INTO categories (category_name) VALUES
('Men'),
('Women'),
('Unisex');

-- Default admin user (email: admin@qscents.com, password: admin123)
-- Default customer (email: user@qscents.com, password: user123)
INSERT INTO users (username, email, contact, password, gender, role) VALUES
('Admin',     'admin@qscents.com', '03001234567',
    '$2y$10$XK26G5o0z55bBHKfIMkGru7rmRGbs84H4qNjt780Csy3Ie43vVK2i', 'Other', 'admin'),
('Demo User', 'user@qscents.com',  '03007654321',
    '$2y$10$QJHvcvwDANFgVe6adHkbk.FG0RtT5iFXYy45ohBsHNIRtNVRWiVhm', 'Male', 'customer');

INSERT INTO products (name, brand, description, price, stock, image_url, category_id) VALUES
('Oud Royal',         'Q Scents', 'A regal blend of aged oud, rose absolute and saffron. Bold, smoky, unforgettable.',           6500.00, 12, 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600',  1),
('Midnight Smoke',    'Q Scents', 'Leather, tobacco and incense fold over warm vanilla. A nocturnal signature.',                7200.00, 8,  'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?w=600',  1),
('Amber Noir',        'Q Scents', 'Resinous amber, black pepper and dry woods. Magnetic and unmistakably masculine.',           5800.00, 14, 'https://images.unsplash.com/photo-1523293182086-7651a899d37f?w=600',  1),
('Rose Mist',         'Q Scents', 'Bulgarian rose petals over white musk and a whisper of bergamot. Soft, romantic, modern.',   3800.00, 20, 'https://images.unsplash.com/photo-1588405748880-12d1d2a59d75?w=600',  2),
('Velvet Iris',       'Q Scents', 'Powdery iris, suede and pink pepper. Quiet luxury in a bottle.',                             4600.00, 10, 'https://images.unsplash.com/photo-1615634260167-c8cdede054de?w=600',  2),
('Jasmine Aurora',    'Q Scents', 'Sambac jasmine and neroli lifted by sparkling citrus. Sunlit and joyful.',                    3200.00, 18, 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=600',  2),
('Ocean Breeze',      'Q Scents', 'Sea salt, driftwood and crisp citrus. Clean, fresh, effortlessly wearable.',                 4000.00, 22, 'https://images.unsplash.com/photo-1610461888750-10bfc601b874?w=600',  3),
('Cedar & Bergamot',  'Q Scents', 'Atlas cedar grounded by bright bergamot and a touch of vetiver. A confident classic.',       4500.00, 16, 'https://images.unsplash.com/photo-1567427018141-0584cfcbf1b8?w=600',  3),
('Vanilla Smoke',     'Q Scents', 'Sweet Madagascan vanilla swirled with smoky birch tar. Cozy and intimate.',                   2800.00, 25, 'https://images.unsplash.com/photo-1547887537-6158d64c35b3?w=600',  3);

-- =====================================================
-- ADVANCED SQL DEMO QUERIES (for documentation / viva)
-- =====================================================
--
-- 1. Inner join with classification (CASE)
-- SELECT name, price,
--   CASE WHEN price >= 5000 THEN 'Premium'
--        WHEN price BETWEEN 3000 AND 4999 THEN 'Mid Range'
--        ELSE 'Budget' END AS tier
-- FROM products;
--
-- 2. Aggregation with HAVING
-- SELECT category_id, COUNT(*) AS total
-- FROM products GROUP BY category_id HAVING total > 1;
--
-- 3. UNION (different tables, same shape)
-- SELECT name AS label FROM products
-- UNION
-- SELECT username FROM users;
--
-- 4. EXISTS
-- SELECT name FROM products p
-- WHERE EXISTS (SELECT 1 FROM order_details od WHERE od.product_id = p.product_id);
--
-- 5. Self join (similar products in same category)
-- SELECT a.name AS p1, b.name AS p2
-- FROM products a JOIN products b
--   ON a.category_id = b.category_id AND a.product_id < b.product_id;
--
-- 6. Use a stored procedure
-- CALL GetTopProducts(5);
-- CALL GetMonthlySales();
--
-- 7. Use a view
-- SELECT * FROM product_view WHERE price_tier = 'Premium';
