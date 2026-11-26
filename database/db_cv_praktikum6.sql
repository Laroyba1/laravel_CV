CREATE DATABASE IF NOT EXISTS db_cv
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_cv;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Login awal: username admin, password admin123
-- Hash dibuat untuk password admin123.
INSERT INTO admin (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE username = VALUES(username);

CREATE TABLE IF NOT EXISTS skill (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_skill VARCHAR(100) NOT NULL,
    tingkat VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS pesan_kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data awal keahlian CV
INSERT INTO skill (nama_skill, tingkat) VALUES
('Blender', 'Menengah'),
('Graphic Design', 'Mahir'),
('Photoshop', 'Menengah'),
('Figma', 'Menengah');
