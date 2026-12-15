-- ============================================================
--  Princess World - database
--  Cara pakai: import file ini lewat phpMyAdmin (tab Import),
--  atau jalankan:  mysql -u root < database/princess_world.sql
--  Akun admin awal  ->  username: admin   password: admin123
-- ============================================================

CREATE DATABASE IF NOT EXISTS princess_world
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE princess_world;

DROP TABLE IF EXISTS pesan;
DROP TABLE IF EXISTS gaun;
DROP TABLE IF EXISTS admin;

-- Akun admin (password disimpan dalam bentuk hash bcrypt, bukan plaintext)
CREATE TABLE admin (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(30)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama          VARCHAR(60)  NOT NULL,
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel utama (CRUD): koleksi gaun princess
-- status 'publish' = tampil ke visitor, 'draft' = hanya terlihat admin
CREATE TABLE gaun (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(80)  NOT NULL,
  kategori   VARCHAR(30)  NOT NULL,
  warna      VARCHAR(40)  NOT NULL,
  bahan      VARCHAR(100) NOT NULL DEFAULT '',
  harga      INT UNSIGNED NOT NULL DEFAULT 0,
  deskripsi  TEXT         NOT NULL,
  gambar     VARCHAR(100) NULL,
  status     ENUM('publish','draft') NOT NULL DEFAULT 'draft',
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_kategori (kategori)
) ENGINE=InnoDB;

-- Pesan dari visitor (form "Contact Princess")
CREATE TABLE pesan (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(60)  NOT NULL,
  email      VARCHAR(100) NOT NULL,
  isi        TEXT         NOT NULL,
  dibaca     TINYINT(1)   NOT NULL DEFAULT 0,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Data awal
INSERT INTO admin (username, password_hash, nama) VALUES
('admin', '$2y$10$mCJfJlq/U8lGYhOcTS9MwuNdSZKnozh95HaPiUMwtFk46IACVxFny', 'Princess Elyynsia');

INSERT INTO gaun (nama, kategori, warna, bahan, harga, deskripsi, gambar, status, created_at) VALUES
('Lavender Dream Gown', 'Ball Gown', 'Lavender & Pink', 'Tulle berlapis dengan taburan payet bunga', 2500000,
 'Gaun pesta berlapis tulle dengan gradasi lavender ke pink yang lembut. Taburan bunga mungil dan payet berkilau membuatnya tampak seperti baru turun dari langit senja kerajaan.',
 'lavender-dream-gown.jpg', 'publish', '2026-12-01 09:00:00'),
('Rose Petal Ruffle Gown', 'Ball Gown', 'Blush Pink', 'Tulle ruffle dengan bordir bunga 3D', 3200000,
 'Rok ruffle bertingkat bak kelopak mawar, dipadu atasan dengan bordir bunga tiga dimensi. Pilihan sempurna untuk pesta dansa di aula istana.',
 'rose-petal-ruffle-gown.jpg', 'publish', '2026-12-02 09:00:00'),
('Blossom Tea Dress', 'Tea Dress', 'Soft Peach', 'Chiffon dengan bordir bunga sakura', 1450000,
 'Dress panjang sebetis berbahan chiffon halus dengan lengan balon dan pita di pinggang. Cantik untuk pesta teh bersama para putri di taman istana.',
 'blossom-tea-dress.jpg', 'publish', '2026-12-03 09:00:00'),
('Crimson Velvet Winter Robe', 'Winter Gown', 'Burgundy', 'Velvet dan chiffon dengan ikat pinggang mutiara', 1850000,
 'Jubah musim dingin berwarna burgundy dengan lengan puff dan ikat pinggang mutiara. Hangat, anggun, dan siap menemani perayaan di istana salju.',
 'crimson-velvet-robe.jpg', 'publish', '2026-12-04 09:00:00'),
('Moonlight Starlight Veil', 'Fairy Gown', 'Silver & Pearl', 'Organza perak dengan kerudung bintang', 2750000,
 'Koleksi baru yang masih dalam tahap desain. Gaun peri berwarna perak mutiara dengan kerudung bertabur bintang. (Draft, belum tampil ke visitor.)',
 NULL, 'draft', '2026-12-10 09:00:00');

INSERT INTO pesan (nama, email, isi, dibaca, created_at) VALUES
('Putri Aurora', 'aurora@example.com', 'Halo Princess Elyynsia! Gaun Rose Petal Ruffle itu cantik sekali, apakah ada ukuran anak-anak?', 0, '2026-12-11 10:15:00');
