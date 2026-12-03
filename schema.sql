-- Skema bersih untuk server (tanpa CREATE DATABASE / DROP).
-- Di shared hosting database dibuat lewat panel (cPanel), lalu pilih database itu di phpMyAdmin sebelum Import.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS todos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status VARCHAR(50) DEFAULT 'Pending',
    completed TINYINT(1) DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    notify_time DATETIME DEFAULT NULL,
    type ENUM('personal', 'shared') DEFAULT 'personal',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_todos_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_todos_type_user (type, user_id)
);