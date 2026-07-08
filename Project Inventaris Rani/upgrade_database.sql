USE db_inventaris_lab;

-- =========================================================
-- UPDATE V2: PRODUCTION-GRADE COFFEE SHOP
-- =========================================================

-- 1. Update kolom Role dengan aman (Mencegah Error Enum)
-- Langkah A: Perluas ENUM terlebih dahulu
ALTER TABLE users MODIFY COLUMN role ENUM('Admin', 'Asisten', 'Manajer', 'Barista') DEFAULT 'Barista';
-- Langkah B: Update data lama (Migrasi)
UPDATE users SET role = 'Manajer' WHERE role = 'Admin';
UPDATE users SET role = 'Barista' WHERE role = 'Asisten' OR role = 'Asisten';
-- Langkah C: Persempit ENUM ke bentuk akhirnya
ALTER TABLE users MODIFY COLUMN role ENUM('Manajer', 'Barista') DEFAULT 'Barista';

-- 2. Tambah kolom satuan dan rasio pada tabel barang
ALTER TABLE barang
ADD COLUMN satuan_beli VARCHAR(30) NULL AFTER nama_barang,
ADD COLUMN satuan_pakai VARCHAR(30) NULL AFTER satuan_beli,
ADD COLUMN rasio_konversi INT DEFAULT 1 AFTER satuan_pakai;

-- 3. Implementasi Soft Deletes (status_aktif)
ALTER TABLE barang ADD COLUMN status_aktif TINYINT(1) DEFAULT 1 AFTER stok;
ALTER TABLE kategori ADD COLUMN status_aktif TINYINT(1) DEFAULT 1 AFTER deskripsi;
ALTER TABLE supplier ADD COLUMN status_aktif TINYINT(1) DEFAULT 1 AFTER alamat;

-- 4. Pembuatan tabel log_aktivitas
CREATE TABLE IF NOT EXISTS log_aktivitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    aksi VARCHAR(100) NOT NULL,
    detail_perubahan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
);
