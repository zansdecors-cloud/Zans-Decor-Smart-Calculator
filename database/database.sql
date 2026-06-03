CREATE DATABASE IF NOT EXISTS zans_decor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zans_decor;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    foto VARCHAR(255) DEFAULT NULL,
    remember_token VARCHAR(100) DEFAULT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS perhitungan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    jenis_perhitungan VARCHAR(60) NOT NULL,
    hasil_json JSON NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_perhitungan_user (user_id),
    INDEX idx_perhitungan_jenis (jenis_perhitungan),
    INDEX idx_perhitungan_created (created_at),
    CONSTRAINT fk_perhitungan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS iklan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    nama_produk VARCHAR(180) NOT NULL,
    harga_produk DECIMAL(15,2) NOT NULL DEFAULT 0,
    jumlah_pesanan INT UNSIGNED NOT NULL DEFAULT 0,
    omset DECIMAL(15,2) NOT NULL DEFAULT 0,
    biaya_iklan DECIMAL(15,2) NOT NULL DEFAULT 0,
    acos DECIMAL(10,2) NOT NULL DEFAULT 0,
    roas DECIMAL(10,2) NOT NULL DEFAULT 0,
    profit DECIMAL(15,2) NOT NULL DEFAULT 0,
    margin DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_iklan_user (user_id),
    INDEX idx_iklan_created (created_at),
    CONSTRAINT fk_iklan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS target_penjualan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    target_bulanan DECIMAL(15,2) NOT NULL DEFAULT 0,
    harga_rata_rata DECIMAL(15,2) NOT NULL DEFAULT 0,
    target_harian DECIMAL(15,2) NOT NULL DEFAULT 0,
    target_mingguan DECIMAL(15,2) NOT NULL DEFAULT 0,
    pesanan_harian DECIMAL(10,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_target_user (user_id),
    INDEX idx_target_created (created_at),
    CONSTRAINT fk_target_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    aktivitas VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_logs_user (user_id),
    INDEX idx_logs_created (created_at),
    CONSTRAINT fk_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (nama, email, password, role, status)
VALUES ('Administrator Zans Decor', 'admin@zansdecor.local', '$2y$12$QF2tIKeUhBL9O1ULtvyGb.F4oS7gyx2KFY4mJb2iYtNBHPh7xnEDC', 'admin', 'aktif')
ON DUPLICATE KEY UPDATE email = VALUES(email);
