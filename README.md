# Minimarket POS — Sistem Kasir & Manajemen Stok

Aplikasi kasir berbasis web (Point of Sale) sederhana untuk minimarket yang dibangun menggunakan PHP (PDO), MySQL, HTML, CSS, dan JavaScript. Aplikasi ini dirancang dengan antarmuka modern yang bersih untuk mencatat transaksi penjualan, menghitung kembalian secara otomatis, mencetak struk, dan mengelola stok barang.

---

## Fitur Utama

- **Manajemen Daftar Barang (`index.php`)**: Menampilkan daftar seluruh produk beserta kode barang, harga dalam format Rupiah, dan indikator jumlah stok tersedia.
- **Input Barang Baru (`tambah_barang.php`)**: Menambahkan data barang baru ke database dengan validasi kode barang unik, harga, dan stok awal.
- **Transaksi Kasir Multi-Item (`transaksi.php`)**:
  - Menambahkan beberapa barang sekaligus ke dalam keranjang belanja.
  - Mengatur kuantitas barang langsung di keranjang dengan tombol `+` dan `-` serta validasi batas stok.
  - Menghitung total belanja dan kembalian secara otomatis (*real-time*) saat kasir memasukkan nominal pembayaran.
  - Menggunakan transaksi database (`beginTransaction` & `commit`) untuk memastikan data penjualan, detail transaksi, dan pengurangan stok tersimpan secara konsisten.
- **Struk Pembayaran & Cetak**: Menampilkan nota transaksi setelah pembayaran berhasil dan mendukung pencetakan struk langsung (`window.print()`).

---

## Struktur Folder

```text
kasir_minimarket/
├── koneksi.php        # Konfigurasi koneksi database MySQL menggunakan PDO
├── database.sql       # Skrip pembuatan database, tabel, dan data awal barang
├── index.php          # Halaman utama untuk melihat daftar & stok barang
├── tambah_barang.php  # Halaman form untuk menambah data barang baru
├── transaksi.php      # Halaman utama kasir (POS) dan cetak struk
└── README.md          # Dokumentasi proyek
```

---

## Struktur Database (`db_minimarket`)

1. **`barang`**: Menyimpan data master produk (`id_barang`, `kode_barang`, `nama_barang`, `harga`, `stok`).
2. **`penjualan`**: Menyimpan ringkasan transaksi (`id_penjualan`, `tanggal`, `total`, `bayar`, `kembalian`).
3. **`detail_penjualan`**: Menyimpan rincian item yang dibeli pada setiap transaksi (`id_detail`, `id_penjualan`, `id_barang`, `jumlah`, `harga`, `subtotal`).

---

## Cara Instalasi & Menjalankan

1. **Persiapkan Server Lokal**
   Pastikan **XAMPP** (atau Laragon/WAMP) sudah terpasang, lalu jalankan modul **Apache** dan **MySQL**.

2. **Letakkan File Proyek**
   Simpan seluruh folder `kasir_minimarket` ke dalam direktori root server lokal Anda:
   ```text
   C:\xampp\htdocs\kasir_minimarket\
   ```

3. **Import Database**
   - Buka browser dan akses `http://localhost/phpmyadmin`.
   - Buka tab **SQL**, salin seluruh isi file `database.sql`, lalu klik **Kirim / Go**.
   - Database `db_minimarket` beserta 5 data barang awal akan otomatis dibuat.

4. **Sesuaikan Koneksi (Opsional)**
   Jika konfigurasi MySQL Anda menggunakan password tertentu, sesuaikan variabel `$user` dan `$password` di dalam file `koneksi.php`.

5. **Buka Aplikasi di Browser**
   - **Daftar Barang**: `http://localhost/kasir_minimarket/index.php`
   - **Tambah Barang**: `http://localhost/kasir_minimarket/tambah_barang.php`
   - **Transaksi Kasir**: `http://localhost/kasir_minimarket/transaksi.php`

---

## Tampilan Aplikasi

### 1. Halaman Daftar Barang (`index.php`)
Menampilkan tabel inventaris barang lengkap dengan kode produk, nama, harga jual, dan sisa stok.

<img width="1920" height="1080" alt="Screenshot (99)" src="https://github.com/user-attachments/assets/5fd282a2-57df-4eec-941b-57e161a636f4" />

### 2. Halaman Tambah Barang (`tambah_barang.php`)
Formulir untuk mendaftarkan produk baru ke dalam database minimarket.

<img width="1920" height="1080" alt="Screenshot (100)" src="https://github.com/user-attachments/assets/c21ee5e4-5ece-465c-87c1-e5b73b1eae00" />

### 3. Halaman Transaksi Kasir (`transaksi.php`)
Antarmuka kasir utama untuk memilih barang, mengatur jumlah pembelian, menghitung kembalian otomatis, dan mencetak struk transaksi.

<img width="1920" height="1080" alt="Screenshot (101)" src="https://github.com/user-attachments/assets/d1b26779-8052-4197-8488-2a58b2b952ff" />
