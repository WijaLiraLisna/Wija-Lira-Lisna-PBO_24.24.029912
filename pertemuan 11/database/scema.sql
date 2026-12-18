CREATE DATABASE IF NOT EXISTS pbo_pertemuan_11
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pbo_pertemuan_11;

CREATE TABLE IF NOT EXISTS items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO items (code, name, category, status) VALUES
('ITM-001', 'Contoh Entitas 1', 'Umum', 'aktif'),
('ITM-002', 'Contoh Entitas 2', 'Umum', 'aktif');
