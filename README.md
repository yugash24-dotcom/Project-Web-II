# Sistem Informasi Penggajian Karyawan

Aplikasi web berbasis PHP dan MySQL untuk mengelola data karyawan, memproses perhitungan gaji bulanan secara otomatis, mencatat riwayat pembayaran, serta mencetak slip gaji resmi.

---

## Fitur Utama

* **Autentikasi & Manajemen Sesi**: Login menggunakan ID Karyawan 5 digit (contoh: `00001`) dan kata sandi terenkripsi (`password_hash`) dengan sesi khusus (`SESS_PENGGAJIAN_TERBARU`).
* **Pendaftaran Karyawan Otomatis**: Pembuatan ID karyawan 5 digit berurutan secara otomatis (`00001`, `00002`, dst.) serta pengisian nominal Gaji Pokok dan Tunjangan otomatis sesuai jabatan yang dipilih (mendukung opsi jabatan kustom *"Lainnya"*).
* **Dashboard & Ringkasan Statistik**: Menampilkan total karyawan terdaftar, jumlah slip gaji yang telah diproses, dan akumulasi total gaji bersih yang dibayarkan.
* **Hak Akses Berbasis Jabatan (RBAC)**: Fitur penghapusan data karyawan dan riwayat penggajian dibatasi hanya untuk jabatan **Manager**, **HRD**, dan **Staf Administrasi**.
* **Validasi Proses Penggajian**:
  * Mencegah penggajian ganda untuk karyawan yang sama pada bulan dan tahun yang sama.
  * Menonaktifkan proses penggajian pada bulan ke-12 (Desember) baik dari sisi klien (JavaScript) maupun server (PHP).
  * Validasi agar nominal potongan tidak melebihi total pendapatan kotor.
* **Cetak Slip Gaji (Siap Print / PDF)**: Halaman slip gaji dengan format nomor slip otomatis (`SLIP-YYYYMM-XXXX`), rincian pendapatan, potongan, gaji bersih (*Take Home Pay*), serta kolom tanda tangan.

---

## Daftar Standar Gaji per Jabatan

|        Jabatan        |   Gaji Pokok   |    Tunjangan   |
| :---------------------| :--------------| :--------------|
| **Manager**           | Rp 25.000.000  | Rp 5.000.000   |
| **Asisten Manager**   | Rp 13.000.000  | Rp 4.500.000   |
| **HRD**               | Rp 8.000.000   | Rp 3.000.000   |
| **Asisten HRD**       | Rp 5.500.000   | Rp 3.500.000   |
| **Staf Administrasi** | Rp 6.000.000   | Rp 2.000.000   |
| **Satpam**            | Rp 5.000.000   | Rp 1.000.000   |
| **Staf Junior**       | Rp 5.000.000   | Rp 1.000.000   |
| **Lainnya**           | *Input Manual* | *Input Manual* |

---

## Struktur File Proyek

```text
penggajian_terbaru/
├── cetak_slip.php            # Halaman tampilan dan cetak slip gaji karyawan
├── dashboard.php             # Halaman utama (Statistik, Daftar Karyawan, Proses & Riwayat Gaji)
├── database.sql              # Skema struktur tabel database MySQL
├── form_tambah_karyawan.php  # Form pendaftaran akun & data karyawan baru
├── hapus_karyawan.php        # Proses penghapusan data karyawan beserta riwayat gajinya
├── hapus_riwayat.php         # Proses penghapusan transaksi riwayat penggajian
├── index.php                 # Halaman login utama aplikasi
├── koneksi.php               # Konfigurasi koneksi database, sesi, dan fungsi helper (rupiah & XSS)
├── logout.php                # Proses keluar akun dan penghapusan sesi
├── proses_gaji.php           # Logika validasi dan perhitungan gaji bersih karyawan
├── tambah_karyawan.php       # Proses penyimpanan data karyawan baru ke database
└── README.md                 # Dokumentasi proyek
```

---

## Tangkapan Layar Aplikasi

### 1. Halaman Login (`index.php`)
Antarmuka masuk menggunakan ID Karyawan numerik dan kata sandi, dilengkapi tombol menuju halaman pendaftaran akun baru.
<img width="1920" height="1080" alt="Screenshot (112)" src="https://github.com/user-attachments/assets/f5f10e8d-36b5-4de5-93a9-092e64aa6b47" />

### 2. Form Pendaftaran Karyawan Baru (`form_tambah_karyawan.php`)
Menampilkan ID karyawan otomatis berikutnya (`00006`) dan kolom gaji pokok serta tunjangan yang menyesuaikan pilihan jabatan.
<img width="1920" height="1080" alt="Screenshot (113)" src="https://github.com/user-attachments/assets/c8b4bb01-916a-4d84-9c0f-0268ddfe9663" />

### 3. Dashboard - Daftar Karyawan (`dashboard.php`)
Menampilkan kartu ringkasan statistik di bagian atas dan tabel daftar seluruh karyawan aktif beserta tombol aksi hapus bagi akun yang memiliki hak akses.
<img width="1920" height="1080" alt="Screenshot (114)" src="https://github.com/user-attachments/assets/9a6b35e0-5cd5-4bad-8249-fbe51eae1969" />

### 4. Dashboard - Proses Penggajian (`dashboard.php?menu=proses-penggajian`)
Formulir untuk memilih karyawan, menentukan tanggal penggajian, dan memasukkan nominal potongan gaji.
<img width="1920" height="1080" alt="Screenshot (115)" src="https://github.com/user-attachments/assets/ea218bb6-6ea3-45e4-bfce-ab2f707b1267" />

### 5. Dashboard - Riwayat Penggajian (`dashboard.php?menu=riwayat-penggajian`)
Menampilkan catatan transaksi penggajian yang telah diproses lengkap dengan tombol **Cetak Slip** dan **Hapus**.
<img width="1920" height="1080" alt="Screenshot (116)" src="https://github.com/user-attachments/assets/b2b8783f-92e7-4aed-be26-bda46bf12f9d" />

---

## Teknologi yang Digunakan

* **Backend**: PHP 8.x (MySQLi Prepared Statements)
* **Database**: MySQL / MariaDB
* **Frontend**: HTML5, CSS3 (Custom Properties / CSS Grid & Flexbox), Vanilla JavaScript
* **Tipografi**: Plus Jakarta Sans

---

## Cara Instalasi & Menjalankan Proyek

1. **Salin Folder Proyek**
   Pindahkan folder `penggajian_terbaru` ke dalam direktori root server lokal Anda (misalnya `C:\xampp\htdocs\penggajian_terbaru`).
2. **Jalankan Server Lokal**
   Buka **XAMPP Control Panel**, lalu aktifkan modul **Apache** dan **MySQL**.
3. **Konfigurasi Database**
   * Buka `http://localhost/phpmyadmin` di browser.
   * Buat database baru bernama **`db_penggajian_terbaru`**.
   * Buat tabel `karyawan` (dengan kolom `id VARCHAR(10) PRIMARY KEY`, `password VARCHAR(255)`, `nama`, `jabatan`, `gaji_pokok`, `tunjangan`) dan tabel `penggajian` sesuai relasi pada kode.
   * Sesuaikan pengaturan koneksi di `koneksi.php` jika diperlukan (`$host`, `$user`, `$pass`, `$db`).
4. **Akses Aplikasi**
   Buka browser dan kunjungi alamat:
   ```text
   http://localhost/penggajian_terbaru/index.php
   ```
5. **Mulai Menggunakan**
   Klik **+ Daftar Akun Karyawan Baru** untuk membuat akun pertama (otomatis mendapatkan ID `00001`), lalu masuk menggunakan ID dan kata sandi tersebut.
