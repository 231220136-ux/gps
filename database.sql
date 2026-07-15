-- ========================================
-- Tugas Praktikum 9: Tabel Users
-- Jalankan SQL ini di phpMyAdmin
-- ========================================

-- Pilih database dari sebelah kiri di phpMyAdmin, lalu import file ini

-- Buat tabel users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    token VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- Insert user default (password: 12345)
-- Password di-hash menggunakan password_hash() PHP
INSERT INTO users (username, password, token) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL)
ON DUPLICATE KEY UPDATE id=id;

-- Catatan: password di atas adalah hash dari '12345' menggunakan password_hash()
-- Jika hash di atas tidak cocok, jalankan script generate_password.php untuk generate ulang

-- ========================================
-- Tabel Barang (Inventori)
-- ========================================
DROP TABLE IF EXISTS barang;

CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    harga INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT ''
) ENGINE=InnoDB;

-- Data contoh barang (Alat Tulis)
INSERT INTO barang (nama_barang, harga) VALUES
('Pensil', 3000),
('Buku Tulis', 5000),
('Pulpen', 4000),
('Penghapus', 2000),
('Penggaris', 6000);
