CREATE DATABASE IF NOT EXISTS db_minimarket;
USE db_minimarket;

CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL
);

CREATE TABLE penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total INT NOT NULL,
    bayar INT NOT NULL,
    kembalian INT NOT NULL
);

CREATE TABLE detail_penjualan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_penjualan INT NOT NULL,
    id_barang INT NOT NULL,
    jumlah INT NOT NULL,
    harga INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (id_penjualan)
        REFERENCES penjualan(id_penjualan),
    FOREIGN KEY (id_barang)
        REFERENCES barang(id_barang)
);

INSERT INTO barang
(kode_barang, nama_barang, harga, stok)
VALUES
('BRG001','Indomie Goreng',3500,100),
('BRG002','Aqua 600 ml',4000,80),
('BRG003','Roti Tawar',16000,50),
('BRG004','Susu UHT',7500,60),
('BRG005','Gula 1 kg',18000,40);
