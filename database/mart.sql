-- Skema database WakiyoMart (database: mart)
-- Jalankan di phpMyAdmin atau MySQL CLI:
--   mysql -u root < database/mart.sql

CREATE DATABASE IF NOT EXISTS `mart`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `mart`;

CREATE TABLE IF NOT EXISTS `user` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `role` ENUM('Administrator', 'Member') NOT NULL DEFAULT 'Member',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `produk` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_produk` VARCHAR(40) NOT NULL,
  `nama_produk` VARCHAR(150) NOT NULL,
  `kategori` VARCHAR(80) NOT NULL DEFAULT 'Sembako',
  `harga` INT UNSIGNED NOT NULL DEFAULT 0,
  `stok` INT NOT NULL DEFAULT 0,
  `satuan` VARCHAR(30) NOT NULL DEFAULT 'pcs',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_produk_kode` (`kode_produk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `user` (`username`, `email`, `password`, `phone`, `role`) VALUES
  ('admin', 'admin@wakiyomart.local', '123456', '081100000001', 'Administrator'),
  ('user',  'user@wakiyomart.local',  '123456', '081100000002', 'Member');
