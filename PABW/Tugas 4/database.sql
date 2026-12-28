-- =========================================================================
-- DATABASE MYSQL: GAMEHUNT STATION MAJALENGKA
-- Cara import: Buka phpMyAdmin -> tab Import -> pilih file database.sql -> Go
-- =========================================================================


-- 0. Tabel User (Role: admin & guest)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama_lengkap VARCHAR(100) NOT NULL,
  role ENUM('admin', 'guest') NOT NULL DEFAULT 'guest',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 1. Tabel Master Zona Konsol
CREATE TABLE IF NOT EXISTS zona_konsol (
  id VARCHAR(30) PRIMARY KEY,
  nama_konsol VARCHAR(80) NOT NULL,
  tier VARCHAR(40) NOT NULL,
  layar VARCHAR(80) NOT NULL,
  badge_color VARCHAR(20) DEFAULT 'slate',
  image_url VARCHAR(255) NOT NULL,
  booking_mode VARCHAR(40) DEFAULT 'OTS',
  fasilitas TEXT NOT NULL
) ENGINE=InnoDB;

-- 2. Tabel Paket Durasi & Harga Rental Konsol
CREATE TABLE IF NOT EXISTS paket_konsol (
  id INT AUTO_INCREMENT PRIMARY KEY,
  zona_id VARCHAR(30) NOT NULL,
  durasi_jam INT NOT NULL,
  harga INT NOT NULL,
  harga_normal INT NOT NULL,
  bonus VARCHAR(80) DEFAULT '',
  FOREIGN KEY (zona_id) REFERENCES zona_konsol(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Tabel Menu Kuliner Rice N Noodle
CREATE TABLE IF NOT EXISTS menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_menu VARCHAR(120) NOT NULL,
  kategori VARCHAR(40) NOT NULL,
  harga INT NOT NULL,
  deskripsi VARCHAR(150) DEFAULT '',
  is_favorit TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 4. Tabel Header Transaksi Pesanan
CREATE TABLE IF NOT EXISTS pesanan (
  id VARCHAR(20) PRIMARY KEY,
  nama_pelanggan VARCHAR(100) NOT NULL,
  no_whatsapp VARCHAR(30) NOT NULL,
  tipe_pesanan VARCHAR(40) NOT NULL,
  tanggal_booking VARCHAR(20) DEFAULT '-',
  jam_booking VARCHAR(10) DEFAULT '-',
  metode_bayar VARCHAR(40) NOT NULL,
  status VARCHAR(30) DEFAULT 'Menunggu',
  total INT NOT NULL,
  catatan TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 5. Tabel Detail Item Pesanan (Gabungan Rental & Makanan)
CREATE TABLE IF NOT EXISTS detail_pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id VARCHAR(20) NOT NULL,
  jenis ENUM('rental', 'food') NOT NULL,
  ref_id VARCHAR(40) NOT NULL,
  nama_item VARCHAR(160) NOT NULL,
  keterangan VARCHAR(120) DEFAULT '',
  qty INT NOT NULL,
  harga_satuan INT NOT NULL,
  subtotal INT NOT NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================================================
-- SEED DATA: USER ADMIN & GUEST
-- Default Admin -> username: admin | password: admin123
-- =========================================================================
DELETE FROM users;
INSERT INTO users (username, password_hash, nama_lengkap, role) VALUES
('admin', SHA2('gamehunt_salt_2026:admin123', 256), 'Administrator Gamehunt', 'admin'),
('guest', '', 'Pengunjung (Guest)', 'guest');

-- =========================================================================
-- SEED DATA: ZONA & PAKET RENTAL KONSOL (SESUAI POSTER RESMI)
-- =========================================================================
DELETE FROM paket_konsol;
DELETE FROM zona_konsol;

INSERT INTO zona_konsol (id, nama_konsol, tier, layar, badge_color, image_url, booking_mode, fasilitas) VALUES
('con-ps3', 'PS3', 'REGULER', 'REG - QLED 4K 43"', 'slate', '', 'OTS', 'Sofa,Smoking Area,Full AC,Full Games'),
('con-ps4pro', 'PS4 Pro', 'REGULER', 'REG - QLED 4K 43"', 'slate', '', 'OTS', 'Sofa,Smoking Area,Full AC,Full Games'),
('con-ps5-semi', 'PS5', 'SEMI VIP', 'REG - QLED 4K 43"', 'blue', '', 'OTS', 'Full AC,Vape Only Area,Soundbar,Bean Bag,Exclusive Games'),
('con-vvip', 'PS5 + Nintendo', 'VVIP ROOM', 'PREM - QLED 4K 55"', 'amber', '', 'RESERVASI / OTS', 'Big Room,Full AC,Soundbar Dolby Atmos,Sofa Recliner 2 Seater,Netflix,Exclusive Online Games'),
('con-ultimate', 'PS5 + Nintendo', 'ULTIMATE ROOM', 'PREM - MINI LED 4K 65"', 'amber', '', 'RESERVASI / OTS', 'Big Room,Full AC,Soundbar Dolby Atmos,Sofa Recliner 3 Seater,Netflix,Exclusive Online Games');

INSERT INTO paket_konsol (zona_id, durasi_jam, harga, harga_normal, bonus) VALUES
-- PS3
('con-ps3', 1, 7000, 7000, ''),
('con-ps3', 2, 14000, 14000, ''),
('con-ps3', 3, 20000, 21000, ''),
('con-ps3', 5, 32000, 35000, ''),
-- PS4 Pro (catatan poster: 5 jam tercantum 32K normal 35K)
('con-ps4pro', 1, 10000, 10000, ''),
('con-ps4pro', 2, 20000, 20000, ''),
('con-ps4pro', 3, 29000, 30000, ''),
('con-ps4pro', 5, 32000, 35000, ''),
-- PS5 Semi VIP
('con-ps5-semi', 1, 23000, 23000, ''),
('con-ps5-semi', 2, 46000, 46000, ''),
('con-ps5-semi', 3, 68000, 69000, ''),
('con-ps5-semi', 5, 110000, 115000, ''),
-- VVIP Room
('con-vvip', 1, 40000, 40000, ''),
('con-vvip', 2, 75000, 80000, 'Free Drink'),
('con-vvip', 3, 110000, 120000, ''),
('con-vvip', 4, 145000, 160000, 'Free French Fries'),
-- Ultimate Room
('con-ultimate', 1, 50000, 50000, ''),
('con-ultimate', 2, 95000, 100000, 'Free Drink'),
('con-ultimate', 3, 140000, 150000, ''),
('con-ultimate', 4, 185000, 200000, 'Free French Fries');

-- =========================================================================
-- SEED DATA: MENU RICE N NOODLE (36 ITEM SESUAI POSTER RESMI)
-- =========================================================================
DELETE FROM menu_items;
ALTER TABLE menu_items AUTO_INCREMENT = 1;

INSERT INTO menu_items (nama_menu, kategori, harga, deskripsi, is_favorit) VALUES
-- Rice Bowl
('Nasi Telor Ceplok Kecap', 'Rice Bowl', 14000, '', 1),
('Nasi Telor Orak Arik Sosis', 'Rice Bowl', 17000, '', 0),
('Nasi Rolade Asam Manis', 'Rice Bowl', 17000, '', 0),
('Nasi Katsu Mayo', 'Rice Bowl', 18000, '', 0),
('Nasi Katsu Teriyaki / BBQ', 'Rice Bowl', 20000, '', 1),
('Nasi Karaage Mayo', 'Rice Bowl', 18000, '', 0),
('Nasi Karaage Teriyaki / BBQ', 'Rice Bowl', 20000, '', 1),
-- Ramen with Topping
('Ramen Kuah Katsu', 'Ramen', 20000, 'Ramen with Topping', 0),
('Ramen Goreng Katsu', 'Ramen', 20000, 'Ramen with Topping', 0),
('Ramen Kuah Karaage', 'Ramen', 21000, 'Ramen with Topping', 0),
('Ramen Goreng Karaage', 'Ramen', 21000, 'Ramen with Topping', 0),
-- Noodle
('Mie Goreng Special', 'Noodle', 15000, 'Topping sayur, kornet, telor', 1),
('Mie Goreng Telor', 'Noodle', 11000, '', 0),
('Mie Goreng Polos', 'Noodle', 8000, '', 0),
('Mie Kuah Special', 'Noodle', 15000, 'Topping sayur, kornet, telor', 1),
('Mie Kuah Telor', 'Noodle', 11000, '', 0),
('Mie Kuah Polos', 'Noodle', 8000, '', 0),
('Ramen Kuah Telor', 'Noodle', 12000, '', 0),
('Ramen Kering Telor', 'Noodle', 12000, '', 0),
('Ramen Kuah Polos', 'Noodle', 9000, '', 0),
('Ramen Kering Polos', 'Noodle', 9000, '', 0),
-- Snacks
('Spicy Chicken Wings', 'Snacks', 30000, '', 1),
('Mini Burger Kentang', 'Snacks', 20000, '', 1),
('Mix Platter Party', 'Snacks', 37000, '', 0),
('Mix Platter Small', 'Snacks', 20000, '', 0),
('Kentang Goreng Party', 'Snacks', 21000, '', 0),
('Kentang Goreng Small', 'Snacks', 13000, '', 0),
('Kentang & Nugget', 'Snacks', 15000, '', 0),
('Kentang & Sosis', 'Snacks', 15000, '', 0),
('Cireng Rujak', 'Snacks', 15000, '', 0),
('Mini Bakpao Ayam (6pcs)', 'Snacks', 10000, '', 0),
('Mini Bakpao Cokelat (6pcs)', 'Snacks', 10000, '', 0),
-- Add-ons
('Telor', 'Add-ons', 5000, 'Add-on', 0),
('Kornet', 'Add-ons', 4000, 'Add-on', 0),
('Nasi', 'Add-ons', 5000, 'Add-on', 0),
('Chili Oil', 'Add-ons', 2000, 'Add-on', 0);
