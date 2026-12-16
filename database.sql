CREATE DATABASE IF NOT EXISTS myfinance_baru;

USE myfinance_baru;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    jenis ENUM('pemasukan', 'pengeluaran') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kategori_id INT NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    keterangan VARCHAR(255),
    tanggal DATE NOT NULL,
    jenis ENUM('pemasukan', 'pengeluaran') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_transaksi_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_transaksi_kategori
        FOREIGN KEY (kategori_id)
        REFERENCES kategori(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS anggaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kategori_id INT NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    periode DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_anggaran_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_anggaran_kategori
        FOREIGN KEY (kategori_id)
        REFERENCES kategori(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tabungan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    nama_tabungan VARCHAR(100) NOT NULL,
    target DECIMAL(15,2) NOT NULL,
    terkumpul DECIMAL(15,2) NOT NULL DEFAULT 0,
    tanggal_target DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_tabungan_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Gaji', 'pemasukan'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Gaji'
    AND jenis = 'pemasukan'
);

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Bonus', 'pemasukan'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Bonus'
    AND jenis = 'pemasukan'
);

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Hadiah', 'pemasukan'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Hadiah'
    AND jenis = 'pemasukan'
);

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Makanan', 'pengeluaran'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Makanan'
    AND jenis = 'pengeluaran'
);

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Transportasi', 'pengeluaran'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Transportasi'
    AND jenis = 'pengeluaran'
);

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Belanja', 'pengeluaran'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Belanja'
    AND jenis = 'pengeluaran'
);

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Pendidikan', 'pengeluaran'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Pendidikan'
    AND jenis = 'pengeluaran'
);

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Kesehatan', 'pengeluaran'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Kesehatan'
    AND jenis = 'pengeluaran'
);

INSERT INTO kategori (nama_kategori, jenis)
SELECT 'Lainnya', 'pengeluaran'
WHERE NOT EXISTS (
    SELECT 1 FROM kategori
    WHERE nama_kategori = 'Lainnya'
    AND jenis = 'pengeluaran'
);
