CREATE DATABASE IF NOT EXISTS toko_sembako_munir CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE toko_sembako_munir;

DROP TABLE IF EXISTS pesan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS admin;

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,           
    nama_lengkap VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL DEFAULT 'Lainnya',
    satuan VARCHAR(50) NOT NULL,
    harga INT UNSIGNED NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    deskripsi TEXT NULL,
    gambar VARCHAR(255) NULL,
    favorit TINYINT(1) NOT NULL DEFAULT 0,
    tampil TINYINT(1) NOT NULL DEFAULT 1,   
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    isi TEXT NOT NULL,
    dibaca TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$7BMz76fT1dd/voWNaabIzuBGSP05KwJSSZOGUITNcPm41IdY4Ndtq', 'Administrator');

INSERT INTO produk (nama, kategori, satuan, harga, stok, deskripsi, gambar, favorit, tampil) VALUES
('Beras Super Cap Mawar', 'Beras', 'Karung 5 kg', 65000, 40, 'Beras super untuk kebutuhan dapur harian. Tersedia eceran maupun grosir.', 'beras.jpg', 1, 1),
('Minyak Goreng Bimoli / Sania', 'Minyak', 'Pouch 2 Liter', 34000, 60, 'Minyak goreng kemasan pouch 2 liter, cocok untuk rumah tangga dan usaha kuliner.', 'minyak.jpg', 1, 1),
('Gula Pasir Gulaku', 'Gula', 'Bungkus 1 kg', 16000, 80, 'Gula pasir kemasan 1 kg.', 'gula.jpg', 1, 1),
('Telur Ayam Ras Fresh', 'Telur', '1 Piring (30 butir)', 50000, 25, 'Telur ayam ras segar, dijual per piring (30 butir).', NULL, 0, 1),
('Tepung Terigu Segitiga Biru', 'Tepung', 'Bungkus 1 kg', 12000, 50, 'Tepung terigu serbaguna untuk kue, gorengan, dan masakan lainnya.', NULL, 0, 1),
('Susu Kental Manis Frisian Flag', 'Susu & Minuman', 'Kaleng 370g', 12500, 30, 'Susu kental manis kemasan kaleng 370 gram.', NULL, 0, 1);
