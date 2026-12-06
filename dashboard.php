<?php
require "koneksi.php";

if (!isset($_SESSION['karyawan_id'])) {
    header("Location: index.php");
    exit;
}

// Ambil jabatan terbaru dari database
$stmt_user = $conn->prepare("SELECT jabatan FROM karyawan WHERE id = ?");
$stmt_user->bind_param("s", $_SESSION['karyawan_id']);
$stmt_user->execute();
$user_login = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

$jabatan_asli = $user_login['jabatan'] ?? ($_SESSION['karyawan_jabatan'] ?? '-');
$jabatan_login = strtolower(trim($jabatan_asli));
$jabatan_diizinkan = ['staf administrasi', 'staff administrasi', 'manager', 'hrd'];
$boleh_hapus = in_array($jabatan_login, $jabatan_diizinkan, true);

// Statistik ringkasan
$stat_karyawan = $conn->query("SELECT COUNT(*) AS total FROM karyawan")->fetch_assoc()['total'] ?? 0;
$stat_gaji = $conn->query("SELECT COUNT(*) AS jumlah, COALESCE(SUM(gaji_bersih), 0) AS total_bayar FROM penggajian")->fetch_assoc();

$data = $conn->query("SELECT * FROM karyawan ORDER BY id ASC");

$riwayat = $conn->query(
    "SELECT p.*, k.nama
    FROM penggajian p
    JOIN karyawan k ON p.karyawan_id = k.id
    ORDER BY p.id DESC"
);

// Menu aktif (default: daftar-karyawan)
$menu = $_GET['menu'] ?? 'daftar-karyawan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - Sistem Penggajian Karyawan</title>
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link href="https://googleapis.com" rel="stylesheet">
<style>
:root {
    --primary: #2563eb;
    --primary-hover: #1d4ed8;
    --primary-soft: #eff6ff;
    --success: #10b981;
    --success-hover: #059669;
    --danger: #ef4444;
    --danger-bg: #fef2f2;
    --bg-page: #f8fafc;
    --surface: #ffffff;
    --text-main: #0f172a;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --radius: 14px;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    background: var(--bg-page);
    color: var(--text-main);
    line-height: 1.5;
    display: flex;
    min-height: 100vh;
}

/* Sidebar Kiri */
.sidebar {
    width: 260px;
    background: var(--surface);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 40;
}

.sidebar-brand {
    padding: 20px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-icon {
    width: 38px;
    height: 38px;
    background: var(--primary);
    color: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 16px;
    flex-shrink: 0;
}

.brand-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--text-main);
}

.brand-sub {
    font-size: 11px;
    color: var(--text-muted);
}

.sidebar-menu {
    padding: 18px 14px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.menu-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--text-muted);
    padding: 0 12px 8px;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 14px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all 0.2s;
}

.menu-item:hover {
    background: #f1f5f9;
    color: var(--text-main);
}

.menu-item.active {
    background: var(--primary-soft);
    color: var(--primary);
}

.sidebar-footer {
    padding: 16px;
    border-top: 1px solid var(--border);
}

.btn-logout {
    display: block;
    width: 100%;
    text-align: center;
    background: var(--danger-bg);
    color: var(--danger);
    border: 1px solid #fecaca;
    padding: 9px 14px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-logout:hover {
    background: var(--danger);
    color: white;
}

/* Main Content Kanan */
.main-wrapper {
    flex: 1;
    margin-left: 260px;
    display: flex;
    flex-direction: column;
}

.topbar {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    padding: 14px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 30;
}

.page-heading {
    font-size: 16px;
    font-weight: 700;
}

.user-info {
    text-align: right;
}

.user-name {
    font-size: 14px;
    font-weight: 600;
}

.user-role {
    font-size: 12px;
    color: var(--text-muted);
}

.container {
    padding: 26px 28px;
    max-width: 1200px;
    width: 100%;
}

/* Summary Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px 22px;
}

.stat-label {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 6px;
}

.stat-value {
    font-size: 22px;
    font-weight: 700;
}

/* Section Card */
.card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 24px;
    margin-bottom: 24px;
}

.card-header {
    margin-bottom: 18px;
}

.card-title {
    font-size: 17px;
    font-weight: 700;
}

.card-desc {
    font-size: 13px;
    color: var(--text-muted);
}

/* Form Grid */
.payroll-form {
    display: grid;
    grid-template-columns: 2fr 1.2fr 1.2fr auto;
    gap: 14px;
    align-items: end;
}

@media (max-width: 900px) {
    .sidebar { width: 210px; }
    .main-wrapper { margin-left: 210px; }
    .payroll-form { grid-template-columns: 1fr; }
}

.form-field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    margin-bottom: 6px;
}

input, select {
    width: 100%;
    padding: 10px 12px;
    font-family: inherit;
    font-size: 14px;
    border: 1px solid var(--border);
    border-radius: 10px;
}

.btn {
    padding: 10px 18px;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    height: 41px;
}

.btn-success {
    background: var(--success);
    color: white;
}

.btn-success:hover {
    background: var(--success-hover);
}

.btn-delete {
    background: var(--danger-bg);
    color: var(--danger);
    border: 1px solid #fecaca;
    padding: 6px 12px;
    height: auto;
    font-size: 12px;
    border-radius: 8px;
}

.btn-delete:hover {
    background: var(--danger);
    color: white;
}

.btn-print {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    padding: 6px 12px;
    height: auto;
    font-size: 12px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
    font-weight: 600;
    white-space: nowrap;
}

.btn-print:hover {
    background: #2563eb;
    color: white;
}

/* Table */
.table-wrap {
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
}

th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    padding: 12px 14px;
    border-bottom: 1px solid var(--border);
    text-align: left;
    white-space: nowrap;
}

td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
    vertical-align: middle;
}

tbody tr:last-child td {
    border-bottom: none;
}

tbody tr:hover {
    background: #f8fafc;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
}

.id-pill {
    font-family: monospace;
    background: #f1f5f9;
    padding: 3px 8px;
    border-radius: 6px;
    font-size: 13px;
}

.text-green { color: #059669; font-weight: 700; }
.text-red { color: #dc2626; }
</style>
</head>
<body>

<!-- SIDEBAR MENU KIRI -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">Rp</div>
        <div>
            <div class="brand-title">Penggajian</div>
            <div class="brand-sub">Sistem SDM &amp; Gaji</div>
        </div>
    </div>

    <nav class="sidebar-menu">
        <div class="menu-label">Menu Utama</div>
        <a href="dashboard.php?menu=daftar-karyawan" class="menu-item <?= $menu === 'daftar-karyawan' ? 'active' : '' ?>">
            Daftar Karyawan
        </a>
        <a href="dashboard.php?menu=proses-penggajian" class="menu-item <?= $menu === 'proses-penggajian' ? 'active' : '' ?>">
            Proses Penggajian
        </a>
        <a href="dashboard.php?menu=riwayat-penggajian" class="menu-item <?= $menu === 'riwayat-penggajian' ? 'active' : '' ?>">
            Riwayat Penggajian
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">Keluar Akun</a>
    </div>
</aside>

<!-- KONTEN UTAMA KANAN -->
<div class="main-wrapper">
    <header class="topbar">
        <div class="page-heading">
            <?php
            if ($menu === 'proses-penggajian') echo "Proses Penggajian";
            elseif ($menu === 'riwayat-penggajian') echo "Riwayat Penggajian";
            else echo "Daftar Karyawan";
            ?>
        </div>
        <div class="user-info">
            <div class="user-name"><?= e($_SESSION['karyawan_nama']) ?></div>
            <div class="user-role">ID: <?= e($_SESSION['karyawan_id']) ?> &bull; <?= e($jabatan_asli) ?></div>
        </div>
    </header>

    <div class="container">
        <!-- Kartu Ringkasan -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Karyawan Terdaftar</div>
                <div class="stat-value"><?= number_format($stat_karyawan, 0, ',', '.') ?> Orang</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Slip Gaji Diproses</div>
                <div class="stat-value"><?= number_format($stat_gaji['jumlah'], 0, ',', '.') ?> Transaksi</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Akumulasi Gaji Bersih Dibayarkan</div>
                <div class="stat-value"><?= rupiah($stat_gaji['total_bayar'] ?? 0) ?></div>
            </div>
        </div>

<?php if ($menu === 'daftar-karyawan'): ?>
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Karyawan Terdaftar</h2>
            <p class="card-desc">Data seluruh karyawan aktif beserta rincian gaji pokok &amp; tunjangan</p>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <?php if ($boleh_hapus): ?>
                        <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                    <tbody>
                        <?php if ($data && $data->num_rows > 0): ?>
                            <?php while ($row = $data->fetch_assoc()): ?>
                            <tr>
                                <td><span class="id-pill"><?= e($row['id']) ?></span></td>
                                <td><strong><?= e($row['nama']) ?></strong></td>
                                <td><span class="badge"><?= e($row['jabatan']) ?></span></td>
                                <td><?= rupiah($row['gaji_pokok']) ?></td>
                                <td><?= rupiah($row['tunjangan']) ?></td>
                                <?php if ($boleh_hapus): ?>
                                <td>
                                    <form action="hapus_karyawan.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus data karyawan ini beserta riwayat gajinya?');" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= $boleh_hapus ? 6 : 5 ?>" style="text-align:center; color:var(--text-muted);">Belum ada data karyawan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
            </table>
        </div>
    </div>
        <?php endif; ?>

        <!-- MENU 1: DAFTAR KARYAWAN -->
        <?php if ($menu === 'daftar-karyawan'): ?>
                        <?php if ($data && $data->num_rows > 0): ?>
                            <?php while ($row = $data->fetch_assoc()): ?>
                            <tr>
                                <td><span class="id-pill"><?= e($row['id']) ?></span></td>
                                <td><strong><?= e($row['nama']) ?></strong></td>
                                <td><span class="badge"><?= e($row['jabatan']) ?></span></td>
                                <td><?= rupiah($row['gaji_pokok']) ?></td>
                                <td><?= rupiah($row['tunjangan']) ?></td>
                                <?php if ($boleh_hapus): ?>
                                <td>
                                    <form action="hapus_karyawan.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus data karyawan ini beserta riwayat gajinya?');" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= e($row['id']) ?>">
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="<?= $boleh_hapus ? 6 : 5 ?>" style="text-align:center; color:var(--text-muted);">Belum ada data karyawan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

         <!-- MENU 2: PROSES PENGGAJIAN -->
        <?php if ($menu === 'proses-penggajian'): ?>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Proses Penggajian Baru</h2>
                <p class="card-desc">Hitung dan simpan rincian gaji bulanan karyawan (Bulan 12 / Desember dinonaktifkan)</p>
            </div>
            <form action="proses_gaji.php" method="POST" class="payroll-form" onsubmit="return cekBulanGaji();">
                <div class="form-field">
                    <label>Pilih Karyawan</label>
                    <select name="karyawan_id" required>
                        <?php
                        $list = $conn->query("SELECT id, nama, jabatan FROM karyawan ORDER BY id ASC");
                        while ($k = $list->fetch_assoc()):
                        ?>
                        <option value="<?= e($k['id']) ?>">
                            <?= e($k['id']) ?> - <?= e($k['nama']) ?> (<?= e($k['jabatan']) ?>)
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-field">
                    <label>Tanggal Penggajian</label>
                    <input type="date" id="tanggal_gaji" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                </div>

                <div class="form-field">
                    <label>Potongan (Rp)</label>
                    <input type="number" name="potongan" value="0" min="0" step="0.01" required>
                </div>

                <button type="submit" class="btn btn-success">Proses Gaji</button>
            </form>
        </div>

        <script>
        function cekBulanGaji() {
            const tgl = document.getElementById('tanggal_gaji').value;
            if (tgl) {
                const bulan = parseInt(tgl.split('-')[1], 10);
                if (bulan === 12) {
                    alert('Proses penggajian tidak dapat dilakukan pada bulan 12 (Desember)!');
                    return false;
                }
            }
            return true;
        }
        </script>
        <?php endif; ?>

         <!-- MENU 3: RIWAYAT PENGGAJIAN -->
        <?php if ($menu === 'riwayat-penggajian'): ?>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Riwayat Penggajian</h2>
                <p class="card-desc">Catatan transaksi pembayaran gaji karyawan</p>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>ID</th>
                            <th>Nama Karyawan</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Potongan</th>
                            <th>Gaji Bersih</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($riwayat && $riwayat->num_rows > 0): ?>
                            <?php while ($r = $riwayat->fetch_assoc()): ?>
                            <tr>
                                <td><?= e($r['tanggal']) ?></td>
                                <td><span class="id-pill"><?= e($r['karyawan_id']) ?></span></td>
                                <td><strong><?= e($r['nama']) ?></strong></td>
                                <td><?= rupiah($r['gaji_pokok']) ?></td>
                                <td><?= rupiah($r['tunjangan']) ?></td>
                                <td class="text-red">- <?= rupiah($r['potongan']) ?></td>
                                <td class="text-green"><?= rupiah($r['gaji_bersih']) ?></td>
                                <td style="display:flex; gap:6px; align-items:center;">
                                    <a href="cetak_slip.php?id=<?= e($r['id']) ?>" class="btn-print">Cetak Slip</a>
                                    <?php if ($boleh_hapus): ?>
                                    <form action="hapus_riwayat.php" method="POST" onsubmit="return confirm('Yakin ingin menghapus riwayat penggajian ini?');" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align:center; color:var(--text-muted);">Belum ada riwayat penggajian.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
