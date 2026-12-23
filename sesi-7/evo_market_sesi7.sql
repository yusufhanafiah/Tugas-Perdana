-- Database final yang terpisah dari Sesi 6 dan versi awal Sesi 7.
CREATE DATABASE IF NOT EXISTS evo_market_sesi7_final
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE evo_market_sesi7_final;

CREATE TABLE IF NOT EXISTS produk (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    harga DECIMAL(11,2) UNSIGNED NOT NULL,
    deskripsi TEXT NOT NULL,
    kategori VARCHAR(30) NOT NULL,
    stok INT UNSIGNED NULL,
    gambar_mime VARCHAR(30) NULL,
    gambar MEDIUMBLOB NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tiga data contoh. Stok dan gambar belum tersedia, sehingga NULL.
-- ID tetap agar impor ulang tidak menggandakan data contoh.
INSERT IGNORE INTO produk (id,nama,harga,deskripsi,kategori,stok) VALUES
    (1,'Nastar Klasik',80000,'Kue kering nastar klasik.','Kue Kering',NULL),
    (2,'Mie Rebus Telur',16000,'Mie rebus disajikan dengan telur.','Makanan',NULL),
    (3,'Air Mineral 330 ml',5000,'Air mineral dalam kemasan 330 ml.','Minuman',NULL);
