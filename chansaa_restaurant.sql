CREATE DATABASE chansaa_restaurant;
USE chansaa_restaurant;

CREATE Table users(
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'cashier', 'kitchen')
);

CREATE TABLE categories(
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(30) NOT NULL
);

CREATE TABLE menus(
    menu_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL, 
    menu_name VARCHAR(50) NOT NULL,
    price INT NOT NULL,
    status VARCHAR(20) NOT NULL,
    CONSTRAINT fk_categories FOREIGN KEY (category_id) REFERENCES categories(category_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

CREATE TABLE orders(
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    table_number TINYINT NOT NULL,
    total_price INT,
    status ENUM('paid', 'pending', 'cooking', 'done'),
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_details(
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_id INT NOT NULL,
    quantity SMALLINT DEFAULT 1,
    subtotal INT DEFAULT 0,
    CONSTRAINT fk_orders FOREIGN KEY (order_id) REFERENCES orders(order_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
    CONSTRAINT fk_menus FOREIGN KEY (menu_id) REFERENCES menus(menu_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

INSERT INTO users(username, password, role) VALUES
('administrator', 'admin#123', 'admin'),
('cashier', 'cashier#123', 'cashier'),
('kitchen', 'kitchen#123', 'kitchen');

INSERT INTO categories(category_name) VALUES
('food'), ('drink'), ('dessert');

INSERT INTO menus (category_id, menu_name, price, status) VALUES

-- ======================
-- MAIN COURSE (1)
-- ======================
(1, 'Grilled Wagyu Steak', 285000, 'available'),
(1, 'Lobster Thermidor', 325000, 'available'),
(1, 'Truffle Mushroom Risotto', 175000, 'available'),
(1, 'Herb Roasted Lamb Rack', 295000, 'available'),
(1, 'Pan Seared Salmon', 210000, 'available'),

-- ======================
-- BEVERAGES (2)
-- ======================
(2, 'Sparkling Water', 45000, 'available'),
(2, 'Fresh Orange Juice', 55000, 'available'),
(2, 'Cappuccino Premium', 65000, 'available'),
(2, 'Red Wine Glass', 120000, 'available'),
(2, 'Signature Mocktail', 85000, 'available'),

-- ======================
-- DESSERT (3)
-- ======================
(3, 'Chocolate Fondant', 95000, 'available'),
(3, 'Classic Tiramisu', 90000, 'available'),
(3, 'Vanilla Bean Creme Brulee', 88000, 'available'),
(3, 'Strawberry Cheesecake', 92000, 'available'),
(3, 'Macaron Selection', 80000, 'available');

INSERT INTO orders (table_number, total_price, status) VALUES
(1, 445000, 'paid'),
(2, 620000, 'cooking'),
(3, 310000, 'done'),
(4, 505000, 'paid'),
(5, 390000, 'pending'),
(6, 670000, 'paid'),
(7, 275000, 'done'),
(8, 520000, 'cooking'),
(9, 180000, 'paid'),
(10, 755000, 'pending');

INSERT INTO order_details (order_id, menu_id, quantity, subtotal) VALUES

-- ORDER 1 (445000)
(1, 1, 1, 285000), -- Wagyu
(1, 6, 1, 45000),  -- Sparkling Water
(1, 11, 1, 95000), -- Fondant
(1, 7, 1, 55000),  -- Orange Juice

-- ORDER 2 (620000)
(2, 2, 1, 325000),
(2, 4, 1, 295000),

-- ORDER 3 (310000)
(3, 3, 1, 175000),
(3, 8, 1, 65000),
(3, 12, 1, 90000),

-- ORDER 4 (505000)
(4, 5, 1, 210000),
(4, 9, 1, 120000),
(4, 13, 1, 88000),
(4, 7, 1, 55000),
(4, 6, 1, 45000),

-- ORDER 5 (390000)
(5, 3, 1, 175000),
(5, 10, 1, 85000),
(5, 14, 1, 92000),
(5, 6, 1, 45000),

-- ORDER 6 (670000)
(6, 1, 1, 285000),
(6, 2, 1, 325000),
(6, 9, 1, 120000),

-- ORDER 7 (275000)
(7, 3, 1, 175000),
(7, 15, 1, 80000),
(7, 6, 1, 45000),

-- ORDER 8 (520000)
(8, 4, 1, 295000),
(8, 5, 1, 210000),
(8, 7, 1, 55000),

-- ORDER 9 (180000)
(9, 12, 1, 90000),
(9, 13, 1, 88000),

-- ORDER 10 (755000)
(10, 2, 1, 325000),
(10, 1, 1, 285000),
(10, 9, 1, 120000),
(10, 11, 1, 95000);
