-- ============================================================
-- Database : ci3_project08
-- Jalankan di phpMyAdmin: Database > Import > pilih file ini
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ci3_project08`
  CHARACTER SET utf8
  COLLATE utf8_general_ci;

USE `ci3_project08`;

-- ------------------------------------------------------------
-- Tabel: users  (akun login)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(100) NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `nama_user`  VARCHAR(150) NOT NULL DEFAULT '',
  `role`       ENUM('admin','user') NOT NULL DEFAULT 'user',
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ------------------------------------------------------------
-- Tabel: posts  (postingan forum)
-- Nama tabel sudah diubah dari 'user' → 'posts' agar lebih jelas
-- Sesuai dengan $table = 'posts' di Forum_model.php
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `posts` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `nama_user`  VARCHAR(150) NOT NULL,
  `isi_post`   TEXT         NOT NULL,
  `foto`       VARCHAR(255)          DEFAULT NULL,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ------------------------------------------------------------
-- Akun admin default
-- username : admin
-- password : admin123
-- ------------------------------------------------------------
INSERT INTO `users` (`username`, `password`, `nama_user`, `role`, `created_at`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', NOW());
