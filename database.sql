CREATE DATABASE IF NOT EXISTS php_crud_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE php_crud_db;

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    department VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO employees (name, email, phone, department) VALUES
('Amit Sharma', 'amit@example.com', '9876543210', 'IT'),
('Priya Patil', 'priya@example.com', '9876501234', 'HR');
