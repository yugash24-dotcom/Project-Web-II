<?php
require "koneksi.php";

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['karyawan_id'])) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!ctype_digit($id)) {
        echo "<script>alert('ID Karyawan hanya boleh diisi dengan angka!');</script>";
    } else {
        $stmt = $conn->prepare("SELECT id, nama, jabatan, password FROM karyawan WHERE id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // Cek kecocokan ID dan Password
        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            $_SESSION['karyawan_id'] = $user['id'];
            $_SESSION['karyawan_nama'] = $user['nama'];
            $_SESSION['karyawan_jabatan'] = $user['jabatan'];
            header("Location: dashboard.php");
            exit;
        } else {
            echo "<script>alert('ID Karyawan atau Password salah!');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - Sistem Informasi Penggajian</title>
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link href="https://googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 24px;
}

.auth-wrapper {
    width: 100%;
    max-width: 420px;
}

.brand-header {
    text-align: center;
    margin-bottom: 24px;
}

.brand-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    background: var(--primary);
    color: white;
    border-radius: 12px;
    font-weight: 700;
    font-size: 20px;
    margin-bottom: 12px;
    box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.4);
}

.brand-header h1 {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--text-main);
}

.brand-header p {
    font-size: 14px;
    color: var(--text-muted);
    margin-top: 4px;
}

.login-card {
    background: var(--surface);
    padding: 32px;
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.05), 0 8px 10px -6px rgba(15, 23, 42, 0.02);
}

.form-group {
    margin-bottom: 18px;
}

label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}

input {
    width: 100%;
    padding: 11px 14px;
    font-family: inherit;
    font-size: 14px;
    color: var(--text-main);
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 10px;
    transition: all 0.2s ease;
}

input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.btn {
    width: 100%;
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
    transition: all 0.2s ease;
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

.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 22px 0;
    color: var(--text-muted);
    font-size: 12px;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid var(--border);
}

.divider span {
    padding: 0 12px;
}

.btn-outline {
    background: #f8fafc;
    color: #334155;
    border: 1px solid var(--border);
}

.btn-outline:hover {
    background: #f1f5f9;
    border-color: #cbd5e1;
}
</style>
</head>
<body>

<div class="auth-wrapper">
    <div class="brand-header">
        <div class="brand-badge">Rp</div>
        <h1>Sistem Penggajian</h1>
        <p>Masuk menggunakan ID Karyawan dan kata sandi Anda</p>
    </div>

    <div class="login-card">
        <form method="POST" action="">
            <div class="form-group">
                <label for="id">ID Karyawan</label>
                <input type="text" id="id" name="id" inputmode="numeric" pattern="[0-9]+" placeholder="Contoh: 1001" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary">Masuk ke Dashboard</button>
        </form>

        <div class="divider"><span>Karyawan baru?</span></div>

        <a href="form_tambah_karyawan.php" class="btn btn-outline">+ Daftar Akun Karyawan Baru</a>
    </div>
</div>

</body>
</html>
