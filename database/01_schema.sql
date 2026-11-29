-- Pharmacy Management System schema
-- Compatible with MySQL 8+ and recent MariaDB versions.
-- This script creates the database if it does not already exist.

CREATE DATABASE IF NOT EXISTS pharmacy_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pharmacy_db;

CREATE TABLE IF NOT EXISTS categories (
    category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suppliers (
    supplier_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    CONSTRAINT uq_suppliers_name_contact UNIQUE (supplier_name, contact_number)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS medicines (
    medicine_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    medicine_name VARCHAR(100) NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    supplier_id INT UNSIGNED NOT NULL,
    batch_number VARCHAR(20) NOT NULL UNIQUE,
    expiry_date DATE NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    CONSTRAINT chk_medicines_price CHECK (unit_price >= 0),
    CONSTRAINT chk_medicines_stock CHECK (stock_quantity >= 0),
    CONSTRAINT chk_medicines_batch_format CHECK (batch_number REGEXP '^[A-Z]{2}-[0-9]{4}$'),
    CONSTRAINT fk_medicines_category FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_medicines_supplier FOREIGN KEY (supplier_id)
        REFERENCES suppliers(supplier_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- One sales row represents one medicine line in a sale.
-- The unit price is stored at the time of sale as a historical snapshot.
CREATE TABLE IF NOT EXISTS sales (
    sale_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    medicine_id INT UNSIGNED NOT NULL,
    quantity_sold INT NOT NULL,
    unit_price_at_sale DECIMAL(10,2) NOT NULL,
    sale_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_sales_quantity CHECK (quantity_sold > 0),
    CONSTRAINT chk_sales_price CHECK (unit_price_at_sale >= 0),
    CONSTRAINT fk_sales_medicine FOREIGN KEY (medicine_id)
        REFERENCES medicines(medicine_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
