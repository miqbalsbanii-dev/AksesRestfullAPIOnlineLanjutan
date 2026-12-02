-- ============================================================================
-- KITCHEN-SYNCH MOBILE — Skema Database MySQL (Modul 12: User & CRUD Menu)
-- Disesuaikan dengan Praktikum 12 Pemrograman Mobile 2 & Data Kitchen-Synch
-- ============================================================================

CREATE DATABASE IF NOT EXISTS db_kitchen_synch_mobile;
USE db_kitchen_synch_mobile;

CREATE TABLE IF NOT EXISTS tbl_user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  tanggal_lahir VARCHAR(50) NOT NULL,
  jenis_kelamin ENUM('Pria', 'Wanita') NOT NULL,
  nomor_hp VARCHAR(25) NOT NULL,
  alamat TEXT NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  gambar VARCHAR(255) DEFAULT 'default_user.png',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tbl_jasa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  nama_jasa VARCHAR(150) NOT NULL,
  deskripsi_singkat VARCHAR(255) NOT NULL,
  uraian_deskripsi TEXT NOT NULL,
  rating INT NOT NULL DEFAULT 5,
  gambar VARCHAR(255) DEFAULT 'nasi_goreng.png',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_jasa_user FOREIGN KEY (id_user) REFERENCES tbl_user(id) ON DELETE CASCADE
);

-- Akun Demo Default (Password plain: kitchen123)
INSERT INTO tbl_user (id, nama, tanggal_lahir, jenis_kelamin, nomor_hp, alamat, email, password, gambar)
VALUES
  (
    1,
    'Chef Kitchen Synch',
    '15 Mei 2002',
    'Pria',
    '081234567890',
    'Jl. Sudirman No. 10, Bengkalis - Riau',
    'admin@kitchensynch.id',
    '608c9d53e3e45f503be15c9759f3c3754a36e82ec7779c11303f27cf2f45c7be',
    'chef_admin.png'
  ),
  (
    2,
    'Raka Pratama (Barista)',
    '22 Agustus 2003',
    'Pria',
    '085274472585',
    'Jl. Ahmad Yani No. 24, Bengkalis - Riau',
    'raka@kitchensynch.id',
    '608c9d53e3e45f503be15c9759f3c3754a36e82ec7779c11303f27cf2f45c7be',
    'kasir_demo.png'
  )
ON DUPLICATE KEY UPDATE email = email;

-- Data Menu Kitchen-Synch (diselaraskan dengan seed.sql MPPL)
INSERT INTO tbl_jasa (id_user, nama_jasa, deskripsi_singkat, uraian_deskripsi, rating, gambar)
VALUES
  (1, 'Nasi Goreng Spesial', 'Stasiun Penggorengan (FRY) • Est. 8 mnt • Rp 32.000', 'Nasi goreng bumbu rempah smoky dengan telur mata sapi, potongan ayam, kerupuk, dan acar segar. Diproses cepat di Stasiun Penggorengan.', 5, 'nasi_goreng.png'),
  (1, 'Ayam Bakar Madu', 'Stasiun Panggangan (GRILL) • Est. 15 mnt • Rp 36.000', 'Ayam kampung ungkep dibakar dengan olesan madu kecap manis, disajikan bersama lalapan segar dan sambal terasi khas Kitchen-Synch.', 5, 'ayam_bakar.png'),
  (1, 'Ayam Geprek Sambal Bawang', 'Stasiun Penggorengan (FRY) • Est. 10 mnt • Rp 28.000', 'Ayam goreng krispi digeprek dengan sambal bawang pedas pilihan dan nasi putih hangat.', 5, 'ayam_geprek.png'),
  (1, 'Sate Ayam 10 Tusuk', 'Stasiun Panggangan (GRILL) • Est. 14 mnt • Rp 34.000', 'Sate dada ayam bakar arang dengan bumbu kacang kental, bawang merah iris, dan kecap manis.', 4, 'sate_ayam.png'),
  (1, 'Ikan Gurame Bakar', 'Stasiun Panggangan (GRILL) • Est. 18 mnt • Rp 68.000', 'Gurame segar bakar bumbu jimbaran spesial untuk 2 porsi, cocok untuk makan bersama di meja keluarga.', 5, 'gurame_bakar.png'),
  (1, 'Mie Goreng Jawa', 'Stasiun Penggorengan (FRY) • Est. 7 mnt • Rp 27.000', 'Mie telur goreng kecap manis dengan sayuran segar, suwiran ayam, dan taburan bawang goreng.', 4, 'mie_goreng.png'),
  (2, 'Es Kopi Susu Gula Aren', 'Stasiun Minuman (BAR) • Est. 3 mnt • Rp 22.000', 'Espresso arabika pilihan dipadukan dengan susu segar creamy dan sirup gula aren murni. Siap saji cepat dari Stasiun Bar.', 5, 'kopi_susu.png'),
  (2, 'Es Teh Manis', 'Stasiun Minuman (BAR) • Est. 2 mnt • Rp 8.000', 'Teh melati segar racikan khas disajikan dingin dengan es kristal.', 5, 'es_teh.png');
