CREATE DATABASE IF NOT EXISTS myfinance_baru;

USE myfinance_baru;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    jenis ENUM('pemasukan', 'pengeluaran') NOT NULL
);

CREATE TABLE transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kategori_id INT NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    keterangan TEXT,
    tanggal DATE NOT NULL,
    jenis ENUM('pemasukan', 'pengeluaran') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        ON DELETE RESTRICT
);

CREATE TABLE anggaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kategori_id INT NOT NULL,
    jumlah DECIMAL(12,2) NOT NULL,
    periode DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,

    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        ON DELETE RESTRICT
);

CREATE TABLE tabungan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_tabungan VARCHAR(100) NOT NULL,
    target DECIMAL(12,2) NOT NULL,
    terkumpul DECIMAL(12,2) DEFAULT 0,
    tanggal_target DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

INSERT INTO kategori (nama_kategori, jenis) VALUES
('Gaji', 'pemasukan'),
('Bonus', 'pemasukan'),
('Hadiah', 'pemasukan'),
('Makanan', 'pengeluaran'),
('Transportasi', 'pengeluaran'),
('Belanja', 'pengeluaran'),
('Pendidikan', 'pengeluaran'),
('Kesehatan', 'pengeluaran'),
('Lain-lain', 'pengeluaran');
