-- DistribuMart - struktur database
-- Cara pakai: buka phpMyAdmin > tab "SQL" > tempel seluruh isi file ini > Go.

CREATE DATABASE IF NOT EXISTS distribumart
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE distribumart;

-- Tabel pengguna (admin dan mitra warung)
CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama          VARCHAR(100) NOT NULL,
  nama_toko     VARCHAR(100) NOT NULL,
  email         VARCHAR(150) NOT NULL UNIQUE,
  whatsapp      VARCHAR(20)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','mitra') NOT NULL DEFAULT 'mitra',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel produk (data yang dikelola lewat CRUD di dashboard admin)
CREATE TABLE IF NOT EXISTS produk (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(150) NOT NULL,
  kategori   ENUM('Sembako','Minyak & Bumbu','Makanan Instan','Minuman') NOT NULL,
  harga      INT UNSIGNED NOT NULL,
  satuan     VARCHAR(30)  NOT NULL,
  stok       INT UNSIGNED NOT NULL DEFAULT 0,
  stok_min   INT UNSIGNED NOT NULL DEFAULT 10,
  aktif      TINYINT(1)   NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun admin awal. Email: admin@distribumart.id  Password: admin12345
-- (segera ganti setelah login pertama)
INSERT INTO users (nama, nama_toko, email, whatsapp, password_hash, role) VALUES
('Admin Utama', 'DistribuMart Pusat', 'admin@distribumart.id', '081200000000',
 '$2y$10$yHPwEzWP05xhCoU9/CfzdeaV1V2KXm8sogrL5/6WB5jRfs/upDqkq', 'admin');

-- Contoh produk (dari produk di website Anda)
INSERT INTO produk (nama, kategori, harga, satuan, stok, stok_min) VALUES
('Beras Premium Ramos 5 kg',  'Sembako',        68500,  'zak',   120, 20),
('Minyak Goreng Sania 2 L',   'Minyak & Bumbu', 32000,  'pouch',  12, 20),
('Gula Pasir Gulaku 1 kg',    'Sembako',        16200,  'bks',    28, 30),
('Indomie Goreng (1 dus)',    'Makanan Instan', 112000, 'dus',     9, 15);
