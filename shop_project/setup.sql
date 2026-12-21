-- Import in phpMyAdmin (Import tab). Re-running it resets the test data.
CREATE DATABASE IF NOT EXISTS shop_test CHARACTER SET utf8mb4;
USE shop_test;

DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS products;

CREATE TABLE customers (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  username       VARCHAR(50) NOT NULL,
  credit_balance DECIMAL(10,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE products (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  name  VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

INSERT INTO customers (username, credit_balance) VALUES
  ('Ali', 100.00),
  ('Sara', 5.00);

INSERT INTO products (name, price) VALUES
  ('Laptop bag', 25.50),
  ('Headphones', 40.00),
  ('Notebook', 3.25);
