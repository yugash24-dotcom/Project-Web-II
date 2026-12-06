<?php
require "koneksi.php";

// Cari ID 5 digit berurutan mulai dari 00001 yang belum terpakai
$nomor = 1;
while (true) {
    $auto_id = str_pad((string)$nomor, 5, "0", STR_PAD_LEFT);
    $cek = $conn->prepare("SELECT id FROM karyawan WHERE id = ?");
    $cek->bind_param("s", $auto_id);
    $cek->execute();
    $cek->store_result();
    if ($cek->num_rows === 0) {
        $cek->close();
        break;
    }
    $cek->close();
    $nomor++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Karyawan Baru - Sistem Penggajian</title>
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link href="https://googleapis.com" rel="stylesheet">
<style>
:root {
    --primary: #2563eb;
    --primary-hover: #1d4ed8;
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
    background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 50%, #eef2ff 100%);
    color: var(--text-main);
    min-height: 100vh;
    padding: 36px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.register-wrapper {
    width: 100%;
    max-width: 520px;
}

.header-box {
    text-align: center;
    margin-bottom: 22px;
}

.brand-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    background: var(--primary);
    color: white;
    border-radius: 12px;
    font-weight: 700;
    font-size: 18px;
    margin-bottom: 12px;
    box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.35);
}

.header-box h1 {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
}

.header-box p {
    font-size: 14px;
    color: var(--text-muted);
    margin-top: 4px;
}

.card {
    background: var(--surface);
    padding: 30px;
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.05);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

@media (max-width: 520px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}

.form-group {
    margin-bottom: 16px;
}

label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}

input, select {
    width: 100%;
    padding: 11px 14px;
    font-family: inherit;
    font-size: 14px;
    color: var(--text-main);
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 10px;
    transition: all 0.2s;
}

input:focus, select:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

input[readonly] {
    background-color: #f1f5f9;
    color: #334155;
    cursor: not-allowed;
    font-weight: 700;
    pointer-events: none;
}

.action-row {
    display: flex;
    gap: 10px;
    margin-top: 8px;
}

.btn {
    flex: 1;
    padding: 12px 16px;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    transition: all 0.2s;
}

.btn-primary {
    background: var(--primary);
    color: white;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.btn-primary:hover {
    background: var(--primary-hover);
    transform: translateY(-1px);
}

.btn-secondary {
    background: #f8fafc;
    color: #475569;
    border: 1px solid var(--border);
}

.btn-secondary:hover {
    background: #f1f5f9;
}
</style>
</head>
<body>

<div class="register-wrapper">
    <div class="header-box">
        <div class="brand-badge">Rp</div>
        <h1>Pendaftaran Karyawan Baru</h1>
        <p>Lengkapi data akun dan nominal gaji sesuai jabatan</p>
    </div>

    <div class="card">
        <form action="tambah_karyawan.php" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label for="id_karyawan">ID Karyawan (Otomatis)</label>
                    <input type="text" name="id" id="id_karyawan" value="<?= e($auto_id) ?>" readonly tabindex="-1" required>
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" name="password" id="password" placeholder="Buat kata sandi" required>
                </div>
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap Karyawan</label>
                <input type="text" name="nama" id="nama" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label for="jabatan">Jabatan</label>
                <select name="jabatan" id="jabatan" onchange="aturGaji()" required>
                    <option value="">-- Pilih Jabatan --</option>
                    <option value="Manager">Manager</option>
                    <option value="Asisten Manager">Asisten Manager</option>
                    <option value="HRD">HRD</option>
                    <option value="Asisten HRD">Asisten HRD</option>
                    <option value="Staf Administrasi">Staf Administrasi</option>
                    <option value="Satpam">Satpam</option>
                    <option value="Staf Junior">Staf Junior</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="form-group" id="grup_jabatan_lainnya" style="display: none;">
                <label for="jabatan_lainnya">Nama Jabatan Lainnya</label>
                <input type="text" name="jabatan_lainnya" id="jabatan_lainnya" placeholder="Masukkan nama jabatan">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="gaji_pokok">Gaji Pokok (Rp)</label>
                    <input type="number" name="gaji_pokok" id="gaji_pokok" placeholder="0" min="0" step="0.01" readonly tabindex="-1" required>
                </div>
                <div class="form-group">
                    <label for="tunjangan">Tunjangan (Rp)</label>
                    <input type="number" name="tunjangan" id="tunjangan" placeholder="0" min="0" step="0.01" readonly tabindex="-1" required>
                </div>
            </div>

            <div class="action-row">
                <a href="index.php" class="btn btn-secondary">Kembali ke Login</a>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
const daftarGaji = {
    "Manager": { gaji: 25000000, tunjangan: 5000000 },
    "Asisten Manager": { gaji: 13000000, tunjangan: 4500000 },
    "HRD": { gaji: 8000000, tunjangan: 3000000 },
    "Asisten HRD": { gaji: 5500000, tunjangan: 3500000 },
    "Staf Administrasi": { gaji: 6000000, tunjangan: 2000000 },
    "Satpam": { gaji: 5000000, tunjangan: 1000000 },
    "Staf Junior": { gaji: 5000000, tunjangan: 1000000 }
};

function aturGaji() {
    const jabatan = document.getElementById("jabatan").value;
    const inputGaji = document.getElementById("gaji_pokok");
    const inputTunjangan = document.getElementById("tunjangan");
    const grupLainnya = document.getElementById("grup_jabatan_lainnya");
    const inputJabatanLainnya = document.getElementById("jabatan_lainnya");

    if (jabatan === "Lainnya") {
        grupLainnya.style.display = "block";
        inputJabatanLainnya.required = true;
        inputGaji.value = "";
        inputTunjangan.value = "";
        inputGaji.readOnly = false;
        inputTunjangan.readOnly = false;
        inputGaji.style.pointerEvents = "auto";
        inputTunjangan.style.pointerEvents = "auto";
    } else if (daftarGaji[jabatan]) {
        grupLainnya.style.display = "none";
        inputJabatanLainnya.required = false;
        inputJabatanLainnya.value = "";
        inputGaji.value = daftarGaji[jabatan].gaji;
        inputTunjangan.value = daftarGaji[jabatan].tunjangan;
        inputGaji.readOnly = true;
        inputTunjangan.readOnly = true;
        inputGaji.style.pointerEvents = "none";
        inputTunjangan.style.pointerEvents = "none";
    } else {
        grupLainnya.style.display = "none";
        inputJabatanLainnya.required = false;
        inputGaji.value = "";
        inputTunjangan.value = "";
        inputGaji.readOnly = true;
        inputTunjangan.readOnly = true;
        inputGaji.style.pointerEvents = "none";
        inputTunjangan.style.pointerEvents = "none";
    }
}
</script>

</body>
</html>
