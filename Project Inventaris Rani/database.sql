-- Membuat database untuk inventaris
CREATE DATABASE IF NOT EXISTS db_inventaris_lab;
USE db_inventaris_lab;

-- Drop tabel jika sudah ada (agar bisa di-import ulang dengan bersih tanpa duplikat)
DROP TABLE IF EXISTS transaksi; -- Tabel lama yang tidak dipakai lagi
DROP TABLE IF EXISTS barang_keluar;
DROP TABLE IF EXISTS barang_masuk;
DROP TABLE IF EXISTS barang;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS supplier;
DROP TABLE IF EXISTS users;

-- 1. Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('Admin', 'Asisten') DEFAULT 'Asisten',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Kategori
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel Supplier
CREATE TABLE supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(150) NOT NULL,
    kontak VARCHAR(50),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Tabel Barang
CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(50) NOT NULL UNIQUE,
    nama_barang VARCHAR(150) NOT NULL,
    id_kategori INT NOT NULL,
    kondisi ENUM('Baik', 'Rusak') DEFAULT 'Baik',
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- 5. Tabel Barang Masuk
CREATE TABLE barang_masuk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_barang INT NOT NULL,
    id_supplier INT NOT NULL,
    id_user INT NOT NULL,
    jumlah INT NOT NULL,
    tanggal_masuk DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    keterangan TEXT,
    FOREIGN KEY (id_barang) REFERENCES barang(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_supplier) REFERENCES supplier(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- 6. Tabel Barang Keluar
CREATE TABLE barang_keluar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_barang INT NOT NULL,
    id_user INT NOT NULL,
    nama_tujuan VARCHAR(100) NOT NULL,
    jumlah INT NOT NULL,
    tanggal_keluar DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    keterangan TEXT,
    FOREIGN KEY (id_barang) REFERENCES barang(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ==========================================
-- INSERT DATA DUMMY TEMA KEDAI KOPI
-- ==========================================

INSERT INTO users (username, password, nama_lengkap, role) VALUES 
('admin', 'admin123', 'Manajer Kedai', 'Admin'),
('barista', 'barista123', 'Budi (Barista)', 'Asisten');

INSERT INTO supplier (nama_supplier, kontak, alamat) VALUES 
('PT Kopi Nusantara', '08123456789', 'Jl. Kebun Kopi No.1, Jakarta'),
('CV Kemasan Maju', '08571234567', 'Jl. Plastik No.5, Bandung');

INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Bahan Kering', 'Biji kopi, gula, bubuk perasa coklat/matcha'),
('Bahan Cair', 'Susu segar UHT, sirup, air mineral'),
('Kemasan', 'Gelas plastik, sedotan, paper bag');

INSERT INTO barang (kode_barang, nama_barang, id_kategori, kondisi, stok) VALUES
('B-001', 'Biji Kopi Arabika', 1, 'Baik', 10),
('B-002', 'Biji Kopi Robusta', 1, 'Baik', 15),
('C-001', 'Susu UHT Full Cream', 2, 'Baik', 20),
('C-002', 'Sirup Karamel', 2, 'Baik', 12),
('K-001', 'Gelas Plastik 16oz', 3, 'Baik', 500),
('K-002', 'Sedotan Kertas', 3, 'Baik', 1000);

-- Insert Transaksi Dummy
INSERT INTO barang_masuk (id_barang, id_supplier, id_user, jumlah, keterangan) VALUES
(1, 1, 1, 5, 'Restock bahan baku mingguan'),
(5, 2, 1, 200, 'Restock kemasan gelas');

INSERT INTO barang_keluar (id_barang, id_user, nama_tujuan, jumlah, keterangan) VALUES
(3, 2, 'Barista Shift Pagi', 2, 'Dipakai untuk operasional pagi'),
(6, 2, 'Barista Shift Pagi', 50, 'Persiapan pesanan harian');
