-- Database (maintenance_db)
CREATE DATABASE IF NOT EXISTS maintenance_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE maintenance_db;

-- Tabel Pengguna Utama (USER)
CREATE TABLE USERS (
    id_users INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    no_telp VARCHAR(15),
    role ENUM('Super Admin', 'Teknisi', 'Kebersihan', 'Pelanggan') NOT NULL
);

-- Tabel Blok Apartemen (BLOK)
CREATE TABLE BLOK (
    id_blok INT AUTO_INCREMENT PRIMARY KEY,
    nama_blok VARCHAR(50) UNIQUE NOT NULL
);

-- Tabel Kategori Komplain (JENIS_KOMPLAIN)
CREATE TABLE JENIS_KOMPLAIN (
    id_jenis INT AUTO_INCREMENT PRIMARY KEY,
    nama_komplain VARCHAR(100) NOT NULL
);

-- Tabel Unit Apartemen (UNIT)
CREATE TABLE UNIT (
    id_unit INT AUTO_INCREMENT PRIMARY KEY,
    id_blok INT NOT NULL,
    nomor_unit VARCHAR(20) UNIQUE NOT NULL,
    luas_unit DECIMAL(10, 2),
    status_hunian ENUM('Terisi', 'Kosong') NOT NULL DEFAULT 'Terisi',
    FOREIGN KEY (id_blok) REFERENCES BLOK(id_blok)
);

-- Tabel Detail Pelanggan (PELANGGAN)
CREATE TABLE PELANGGAN (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    id_users INT UNIQUE NOT NULL,
    id_unit INT NOT NULL,
    FOREIGN KEY (id_users) REFERENCES USERS(id_users),
    FOREIGN KEY (id_unit) REFERENCES UNIT(id_unit)
);

-- Tabel Detail Komplain yang Diajukan (KOMPLAIN)
CREATE TABLE KOMPLAIN (
    id_komplain INT AUTO_INCREMENT PRIMARY KEY,
    id_unit INT NOT NULL,
    id_pelanggan INT NOT NULL,
    id_jenis INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    foto_bukti VARCHAR(255), -- Path atau URL ke file gambar
    tanggal_diajukan DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Diajukan', 'Diproses', 'Selesai', 'Ditolak') NOT NULL DEFAULT 'Diajukan',
    FOREIGN KEY (id_unit) REFERENCES UNIT(id_unit),
    FOREIGN KEY (id_pelanggan) REFERENCES PELANGGAN(id_pelanggan),
    FOREIGN KEY (id_jenis) REFERENCES JENIS_KOMPLAIN(id_jenis)
);

-- Tabel Penugasan Komplain ke Teknisi (PENUGASAN_KOMPLAIN)
CREATE TABLE PENUGASAN_KOMPLAIN (
    id_penugasan INT AUTO_INCREMENT PRIMARY KEY,
    id_komplain INT UNIQUE NOT NULL, -- Setiap komplain hanya bisa ditugaskan sekali
    id_teknisi INT NOT NULL,
    tanggal_mulai DATETIME NOT NULL,
    tanggal_selesai DATETIME,
    catatan_teknisi TEXT,
    FOREIGN KEY (id_komplain) REFERENCES KOMPLAIN(id_komplain),
    FOREIGN KEY (id_teknisi) REFERENCES USERS(id_users) -- Teknis adalah USER dengan role 'Teknisi' atau 'Kebersihan'
);

-- Tabel Jenis Pekerjaan Rutin (JENIS_TUGAS_BERKALA)
CREATE TABLE JENIS_TUGAS_BERKALA (
    id_jenis_berkala INT AUTO_INCREMENT PRIMARY KEY,
    jenis_tugas VARCHAR(100) NOT NULL,
    nama_tugas VARCHAR(100) NOT NULL,
    frekuensi ENUM('Harian', 'Mingguan', 'Bulanan', 'Tahunan') NOT NULL
);

-- Tabel Tugas Terjadwal yang Digenerate Sistem (JADWAL_TUGAS)
CREATE TABLE JADWAL_TUGAS (
    id_jadwal INT AUTO_INCREMENT PRIMARY KEY,
    id_jenis_berkala INT NOT NULL,
    id_users INT NOT NULL, -- Teknisi atau Kebersihan yang ditugaskan
    id_unit INT NULL, -- NULL jika tugas bersifat umum (e.g., area publik)
    tanggal_target DATE NOT NULL,
    tanggal_realisasi DATETIME,
    status ENUM('Belum Dikerjakan', 'Proses', 'Selesai', 'Gagal') NOT NULL DEFAULT 'Belum Dikerjakan',
    catatan_teknisi TEXT,
    FOREIGN KEY (id_jenis_berkala) REFERENCES JENIS_TUGAS_BERKALA(id_jenis_berkala),
    FOREIGN KEY (id_users) REFERENCES USERS(id_users),
    FOREIGN KEY (id_unit) REFERENCES UNIT(id_unit)
);