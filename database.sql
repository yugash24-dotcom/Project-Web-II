CREATE DATABASE IF NOT EXISTS db_penggajian;
USE db_penggajian;

CREATE TABLE karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL,
    tunjangan DECIMAL(15,2) NOT NULL DEFAULT 0
);

CREATE TABLE penggajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    tanggal DATE NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL,
    tunjangan DECIMAL(15,2) NOT NULL,
    potongan DECIMAL(15,2) NOT NULL,
    gaji_bersih DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (karyawan_id)
        REFERENCES karyawan(id)
        ON DELETE RESTRICT
);

INSERT INTO karyawan
(nama, jabatan, gaji_pokok, tunjangan)
VALUES
('Andi Saputra', 'Manager', 7000000, 1500000),
('Budi Santoso', 'Staff Administrasi', 4000000, 500000),
('Citra Dewi', 'Kasir', 3500000, 300000);
