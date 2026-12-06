<?php
require 'koneksi.php';

$pesan = "";
$tipePesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode']);
    $nama = trim($_POST['nama']);
    $harga = filter_var($_POST['harga'], FILTER_VALIDATE_INT);
    $stok = filter_var($_POST['stok'], FILTER_VALIDATE_INT);

    if ($kode === '' || $nama === '' ||
        $harga === false || $harga < 0 ||
        $stok === false || $stok < 0) {
        $pesan = "Data barang tidak valid.";
        $tipePesan = "error";
    } else {
        try {
            $sql = "INSERT INTO barang (kode_barang, nama_barang, harga, stok) VALUES (?, ?, ?, ?)";
            $stmt = $koneksi->prepare($sql);
            $stmt->execute([$kode, $nama, $harga, $stok]);
            $pesan = "Barang berhasil disimpan.";
            $tipePesan = "sukses";
        } catch (PDOException $e) {
            $pesan = "Gagal menyimpan. Periksa kode barang (mungkin sudah terdaftar).";
            $tipePesan = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Minimarket POS - Tambah Barang</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background-color: #f8f9fa;
        color: #111827;
        padding: 32px 16px;
    }
    .pos-card {
        max-width: 600px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
        border: 1px solid #f0f0f0;
        padding: 32px;
    }
    .pos-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 24px;
        border-bottom: 1px solid #f1f3f5;
        margin-bottom: 24px;
    }
    .brand {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .brand-icon {
        width: 46px;
        height: 46px;
        background-color: #d71920;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
    }
    .brand-title { font-size: 19px; font-weight: 700; }
    .brand-subtitle { font-size: 13px; color: #6b7280; }
    .btn-back {
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        background: #f3f4f6;
        padding: 8px 16px;
        border-radius: 999px;
    }
    .section-title { font-size: 17px; font-weight: 700; margin-bottom: 18px; }
    .form-group { margin-bottom: 16px; }
    label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 6px;
    }
    input {
        width: 100%;
        padding: 12px 14px;
        font-size: 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #f9fafb;
        outline: none;
    }
    input:focus {
        background: #ffffff;
        border-color: #111827;
    }
    .btn-submit {
        width: 100%;
        background: #0f1115;
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 14px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 8px;
    }
    .btn-submit:hover { background: #272a30; }
    .alert {
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 14px;
        margin-bottom: 18px;
    }
    .alert.sukses { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .alert.error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
</style>
</head>
<body>
<div class="pos-card">
    <div class="pos-header">
        <div class="brand">
            <div class="brand-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </div>
            <div>
                <div class="brand-title">MINIMARKET POS</div>
                <div class="brand-subtitle">Input Data Barang</div>
            </div>
        </div>
        <a href="index.php" class="btn-back">&larr; Kembali</a>
    </div>

    <?php if ($pesan !== ""): ?>
        <div class="alert <?= $tipePesan ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <div class="section-title">Tambah Barang Baru</div>

    <form method="POST">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode" placeholder="Contoh: BRG006" required>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama" placeholder="Contoh: Teh Botol Sosro" required>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" min="0" placeholder="5000" required>
        </div>

        <div class="form-group">
            <label>Stok Awal</label>
            <input type="number" name="stok" min="0" placeholder="50" required>
        </div>

        <button type="submit" class="btn-submit">Simpan Barang</button>
    </form>
</div>
</body>
</html>
