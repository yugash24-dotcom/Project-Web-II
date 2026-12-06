<?php
require 'koneksi.php';

$query = $koneksi->query(
    "SELECT * FROM barang ORDER BY id_barang DESC"
);
$barang = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Minimarket POS - Daftar Barang</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        background-color: #f8f9fa;
        color: #111827;
        padding: 32px 16px;
    }
    .pos-card {
        max-width: 850px;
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
    .brand-title {
        font-size: 19px;
        font-weight: 700;
    }
    .brand-subtitle {
        font-size: 13px;
        color: #6b7280;
    }
    .actions {
        display: flex;
        gap: 10px;
    }
    .btn {
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        padding: 10px 18px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-dark {
        background: #0f1115;
        color: #ffffff;
    }
    .btn-dark:hover { background: #272a30; }
    .btn-light {
        background: #f3f4f6;
        color: #111827;
    }
    .btn-light:hover { background: #e5e7eb; }

    .section-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 16px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th {
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        padding: 12px 8px;
        border-bottom: 1px solid #e5e7eb;
    }
    td {
        padding: 14px 8px;
        font-size: 14px;
        border-bottom: 1px solid #f3f4f6;
    }
    .kode-badge {
        background: #f3f4f6;
        padding: 4px 10px;
        border-radius: 6px;
        font-family: monospace;
        font-size: 13px;
    }
    .stok-badge {
        background: #ecfdf5;
        color: #059669;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }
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
                <div class="brand-subtitle">Manajemen Stok &amp; Kasir</div>
            </div>
        </div>
        <div class="actions">
            <a href="tambah_barang.php" class="btn btn-light">+ Tambah Barang</a>
            <a href="transaksi.php" class="btn btn-dark">Buka Transaksi Kasir</a>
        </div>
    </div>

    <div class="section-title">Daftar Barang Minimarket</div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($barang as $b): ?>
            <tr>
                <td><span class="kode-badge"><?= htmlspecialchars($b['kode_barang']) ?></span></td>
                <td><strong><?= htmlspecialchars($b['nama_barang']) ?></strong></td>
                <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                <td><span class="stok-badge"><?= (int)$b['stok'] ?> pcs</span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>