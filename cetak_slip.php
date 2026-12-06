<?php
require "koneksi.php";

if (!isset($_SESSION['karyawan_id'])) {
    header("Location: index.php");
    exit;
}

$id_slip = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

if ($id_slip === false || $id_slip <= 0) {
    exit("ID slip gaji tidak valid.");
}

// Ambil detail penggajian beserta data karyawan
$stmt = $conn->prepare(
    "SELECT p.*, k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     WHERE p.id = ?"
);
$stmt->bind_param("i", $id_slip);
$stmt->execute();
$slip = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$slip) {
    exit("Data slip gaji tidak ditemukan.");
}

// Format tanggal Indonesia
$bulan_indo = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
];
$ts = strtotime($slip['tanggal']);
$tgl_format = date('d', $ts) . ' ' . $bulan_indo[(int)date('n', $ts)] . ' ' . date('Y', $ts);
$periode_bulan = $bulan_indo[(int)date('n', $ts)] . ' ' . date('Y', $ts);
$no_slip = "SLIP-" . date('Ym', $ts) . "-" . str_pad((string)$slip['id'], 4, "0", STR_PAD_LEFT);
$total_pendapatan = (float)$slip['gaji_pokok'] + (float)$slip['tunjangan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Slip Gaji - <?= e($slip['nama']) ?> (<?= e($periode_bulan) ?>)</title>
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link href="https://googleapis.com" rel="stylesheet">
<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    background: #f1f5f9;
    color: #0f172a;
    padding: 30px 16px;
}

.action-bar {
    max-width: 720px;
    margin: 0 auto 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.btn {
    padding: 10px 18px;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    border: none;
    border-radius: 9px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-back {
    background: #ffffff;
    color: #334155;
    border: 1px solid #cbd5e1;
}

.btn-back:hover {
    background: #f8fafc;
}

.btn-print {
    background: #2563eb;
    color: #ffffff;
}

.btn-print:hover {
    background: #1d4ed8;
}

.slip-paper {
    max-width: 720px;
    margin: 0 auto;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 36px 40px;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
}

.slip-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    border-bottom: 2px solid #0f172a;
    padding-bottom: 18px;
    margin-bottom: 24px;
}

.company-name {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.company-sub {
    font-size: 13px;
    color: #475569;
    margin-top: 2px;
}

.slip-title-box {
    text-align: right;
}

.slip-title {
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    color: #2563eb;
}

.slip-no {
    font-size: 12px;
    font-family: monospace;
    color: #475569;
    margin-top: 4px;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px 24px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 26px;
    font-size: 14px;
}

.info-row {
    display: flex;
    justify-content: space-between;
}

.info-label {
    color: #64748b;
}

.info-val {
    font-weight: 600;
    color: #0f172a;
}

.salary-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 24px;
    font-size: 14px;
}

.salary-table th {
    background: #f1f5f9;
    text-align: left;
    padding: 11px 14px;
    font-size: 12px;
    text-transform: uppercase;
    color: #475569;
    border-top: 1px solid #cbd5e1;
    border-bottom: 1px solid #cbd5e1;
}

.salary-table th:last-child,
.salary-table td:last-child {
    text-align: right;
}

.salary-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #e2e8f0;
}

.row-subtotal td {
    font-weight: 600;
    background: #fafafa;
}

.row-deduction td:last-child {
    color: #dc2626;
}

.net-pay-box {
    background: #eff6ff;
    border: 1.5px solid #bfdbfe;
    border-radius: 10px;
    padding: 16px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 36px;
}

.net-label {
    font-size: 14px;
    font-weight: 700;
    color: #1e3a8a;
    text-transform: uppercase;
}

.net-amount {
    font-size: 22px;
    font-weight: 700;
    color: #1d4ed8;
}

.signature-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    text-align: center;
    font-size: 13px;
    color: #334155;
    margin-top: 20px;
}

.sig-space {
    height: 68px;
}

.sig-name {
    font-weight: 700;
    text-decoration: underline;
    color: #0f172a;
}

/* Aturan Khusus Saat Dicetak */
@media print {
    body {
        background: #ffffff;
        padding: 0;
    }
    .action-bar {
        display: none;
    }
    .slip-paper {
        box-shadow: none;
        border: none;
        padding: 10px;
        max-width: 100%;
    }
}
</style>
</head>
<body>

<div class="action-bar">
    <a href="dashboard.php?menu=riwayat-penggajian" class="btn btn-back">&larr; Kembali ke Riwayat</a>
    <button onclick="window.print()" class="btn btn-print">Cetak / Simpan PDF</button>
</div>

<div class="slip-paper">
    <div class="slip-header">
        <div>
            <div class="company-name">SISTEM PENGGAJIAN KARYAWAN</div>
            <div class="company-sub">Divisi Sumber Daya Manusia &amp; Keuangan</div>
        </div>
        <div class="slip-title-box">
            <div class="slip-title">Slip Gaji Karyawan</div>
            <div class="slip-no"><?= e($no_slip) ?></div>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-row">
            <span class="info-label">ID Karyawan</span>
            <span class="info-val"><?= e($slip['karyawan_id']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Periode Gaji</span>
            <span class="info-val"><?= e($periode_bulan) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Nama Karyawan</span>
            <span class="info-val"><?= e($slip['nama']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Tanggal Cetak</span>
            <span class="info-val"><?= e($tgl_format) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Jabatan</span>
            <span class="info-val"><?= e($slip['jabatan']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">Status Pembayaran</span>
            <span class="info-val" style="color:#059669;">Lunas / Dibayarkan</span>
        </div>
    </div>

    <table class="salary-table">
        <thead>
            <tr>
                <th>Keterangan Komponen Gaji</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Gaji Pokok</td>
                <td><?= rupiah($slip['gaji_pokok']) ?></td>
            </tr>
            <tr>
                <td>Tunjangan Jabatan / Tetap</td>
                <td><?= rupiah($slip['tunjangan']) ?></td>
            </tr>
            <tr class="row-subtotal">
                <td>Total Pendapatan Kotor</td>
                <td><?= rupiah($total_pendapatan) ?></td>
            </tr>
            <tr class="row-deduction">
                <td>Potongan</td>
                <td>- <?= rupiah($slip['potongan']) ?></td>
            </tr>
        </tbody>
    </table>

    <div class="net-pay-box">
        <span class="net-label">Total Gaji Bersih Diterima (Take Home Pay)</span>
        <span class="net-amount"><?= rupiah($slip['gaji_bersih']) ?></span>
    </div>

    <div class="signature-grid">
        <div>
            <div>Penerima,</div>
            <div class="sig-space"></div>
            <div class="sig-name"><?= e($slip['nama']) ?></div>
            <div><?= e($slip['jabatan']) ?></div>
        </div>
        <div>
            <div>Disetujui Oleh,</div>
            <div class="sig-space"></div>
            <div class="sig-name"><?= e($_SESSION['karyawan_nama']) ?></div>
            <div><?= e($slip['jabatan'] === 'Manager' ? 'Keuangan / HRD' : $_SESSION['karyawan_jabatan']) ?></div>
        </div>
    </div>
</div>

</body>
</html>
