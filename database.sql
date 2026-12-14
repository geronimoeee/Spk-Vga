CREATE DATABASE IF NOT EXISTS spk_vga CHARACTER SET utf8mb4;
USE spk_vga;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan'
) ENGINE=InnoDB;

CREATE TABLE vga (
  id_vga INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL,
  kelas ENUM('Entry','Menengah','Tinggi') NOT NULL,
  vram INT NOT NULL,
  daya_psu INT NOT NULL,
  harga INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE data_latih (
  id_latih INT AUTO_INCREMENT PRIMARY KEY,
  budget ENUM('Rendah','Sedang','Tinggi') NOT NULL,
  kebutuhan ENUM('Office','Gaming','Editing') NOT NULL,
  resolusi ENUM('HD','FHD','QHD') NOT NULL,
  psu ENUM('Kecil','Cukup','Besar') NOT NULL,
  kelas ENUM('Entry','Menengah','Tinggi') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE konsultasi (
  id_konsultasi INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  budget ENUM('Rendah','Sedang','Tinggi') NOT NULL,
  kebutuhan ENUM('Office','Gaming','Editing') NOT NULL,
  resolusi ENUM('HD','FHD','QHD') NOT NULL,
  psu ENUM('Kecil','Cukup','Besar') NOT NULL,
  kelas_hasil ENUM('Entry','Menengah','Tinggi') NOT NULL,
  tanggal TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (nama, username, password, role) VALUES
('Admin Toko', 'admin', '$2y$10$pcIA1y9Z3CXpqZp2xU664eEyOkGwJpnNCqbiuMR0JqPFg09LLB7zG', 'admin'),
('Pelanggan Demo', 'pelanggan', '$2y$10$j/YkGdISBwiobWF5SGbvBu87jIM1M3oEdZtvdzXKQkj/FuKaHnTlO', 'pelanggan');

INSERT INTO vga (nama, kelas, vram, daya_psu, harga) VALUES
('NVIDIA GeForce GT 1030', 'Entry', 2, 300, 1300000),
('AMD Radeon RX 6400', 'Entry', 4, 350, 2000000),
('NVIDIA GeForce GTX 1650', 'Entry', 4, 300, 2300000),
('AMD Radeon RX 6500 XT', 'Entry', 4, 400, 2500000),
('AMD Radeon RX 6600', 'Menengah', 8, 450, 3400000),
('NVIDIA GeForce RTX 3050', 'Menengah', 8, 550, 3700000),
('AMD Radeon RX 7600', 'Menengah', 8, 550, 4500000),
('NVIDIA GeForce RTX 4060', 'Menengah', 8, 550, 5200000),
('AMD Radeon RX 7700 XT', 'Tinggi', 12, 700, 7400000),
('NVIDIA GeForce RTX 4060 Ti', 'Tinggi', 16, 550, 7900000),
('AMD Radeon RX 7800 XT', 'Tinggi', 16, 700, 8900000),
('NVIDIA GeForce RTX 4070 SUPER', 'Tinggi', 12, 650, 10500000);

INSERT INTO data_latih (budget, kebutuhan, resolusi, psu, kelas) VALUES
('Rendah', 'Office', 'HD', 'Kecil', 'Entry'),
('Rendah', 'Office', 'FHD', 'Cukup', 'Entry'),
('Rendah', 'Gaming', 'HD', 'Kecil', 'Entry'),
('Rendah', 'Gaming', 'FHD', 'Cukup', 'Entry'),
('Rendah', 'Gaming', 'FHD', 'Besar', 'Entry'),
('Rendah', 'Editing', 'HD', 'Cukup', 'Entry'),
('Rendah', 'Editing', 'FHD', 'Kecil', 'Entry'),
('Rendah', 'Editing', 'QHD', 'Cukup', 'Entry'),
('Sedang', 'Office', 'HD', 'Cukup', 'Entry'),
('Sedang', 'Office', 'FHD', 'Besar', 'Entry'),
('Sedang', 'Office', 'QHD', 'Cukup', 'Entry'),
('Sedang', 'Gaming', 'HD', 'Cukup', 'Menengah'),
('Sedang', 'Gaming', 'FHD', 'Cukup', 'Menengah'),
('Sedang', 'Gaming', 'FHD', 'Besar', 'Menengah'),
('Sedang', 'Gaming', 'QHD', 'Cukup', 'Menengah'),
('Sedang', 'Gaming', 'FHD', 'Kecil', 'Entry'),
('Sedang', 'Editing', 'HD', 'Cukup', 'Menengah'),
('Sedang', 'Editing', 'FHD', 'Besar', 'Menengah'),
('Sedang', 'Editing', 'QHD', 'Cukup', 'Menengah'),
('Sedang', 'Editing', 'HD', 'Kecil', 'Entry'),
('Tinggi', 'Office', 'HD', 'Cukup', 'Entry'),
('Tinggi', 'Office', 'FHD', 'Besar', 'Entry'),
('Tinggi', 'Gaming', 'HD', 'Cukup', 'Menengah'),
('Tinggi', 'Gaming', 'HD', 'Besar', 'Menengah'),
('Tinggi', 'Gaming', 'FHD', 'Cukup', 'Menengah'),
('Tinggi', 'Gaming', 'FHD', 'Besar', 'Tinggi'),
('Tinggi', 'Gaming', 'QHD', 'Cukup', 'Tinggi'),
('Tinggi', 'Gaming', 'QHD', 'Besar', 'Tinggi'),
('Tinggi', 'Editing', 'FHD', 'Besar', 'Tinggi'),
('Tinggi', 'Editing', 'QHD', 'Besar', 'Tinggi'),
('Tinggi', 'Editing', 'HD', 'Cukup', 'Menengah'),
('Tinggi', 'Gaming', 'QHD', 'Kecil', 'Entry'),
('Tinggi', 'Editing', 'FHD', 'Cukup', 'Menengah'),
('Tinggi', 'Editing', 'QHD', 'Cukup', 'Tinggi');
