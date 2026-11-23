-- Shopping Cart Application - Database Export
-- Week 2: Creating the Database and Application Framework

CREATE DATABASE IF NOT EXISTS shopping_cart_db;
USE shopping_cart_db;

DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS products;

-- Products shown on the Catalog page
CREATE TABLE products (
    product_id          INT AUTO_INCREMENT PRIMARY KEY,
    product_name        VARCHAR(100)  NOT NULL,
    product_description VARCHAR(255)  NOT NULL,
    product_cost        DECIMAL(10,2) NOT NULL CHECK (product_cost >= 0)
);

-- Quantity of each product currently in the cart (never below 0)
CREATE TABLE cart_items (
    cart_item_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id   INT NOT NULL UNIQUE,
    quantity     INT NOT NULL DEFAULT 0 CHECK (quantity >= 0),
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

INSERT INTO products (product_name, product_description, product_cost) VALUES
('Wireless Mouse',      'Ergonomic 2.4 GHz wireless mouse with USB receiver',        19.99),
('Mechanical Keyboard', 'Full-size keyboard with tactile switches and backlight',    69.99),
('USB-C Hub',           '6-in-1 hub with HDMI, USB 3.0 ports, and SD card reader',   34.50),
('Laptop Stand',        'Adjustable aluminum stand for laptops up to 17 inches',     27.95),
('Noise-Canceling Headphones', 'Over-ear Bluetooth headphones with 30-hour battery', 89.00),
('Webcam 1080p',        'Full HD webcam with built-in microphone',                   45.25);