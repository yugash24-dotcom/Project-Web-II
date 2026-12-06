<?php
require "koneksi.php";

if (!isset($_SESSION['karyawan_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php?menu=riwayat-penggajian");
    exit;
}

// Verifikasi jabatan akun yang sedang login
$stmt_auth = $conn->prepare("SELECT jabatan FROM karyawan WHERE id = ?");
$stmt_auth->bind_param("s", $_SESSION['karyawan_id']);
$stmt_auth->execute();
$akun_login = $stmt_auth->get_result()->fetch_assoc();
$stmt_auth->close();

$jabatan_login = strtolower(trim($akun_login['jabatan'] ?? ''));
$jabatan_diizinkan = ['staf administrasi', 'staff administrasi', 'manager', 'hrd'];

if (!in_array($jabatan_login, $jabatan_diizinkan, true)) {
    echo "<script>
        alert('Akses ditolak! Hanya Manager, HRD, dan Staf Administrasi yang dapat menghapus riwayat penggajian.');
        window.location.href = 'dashboard.php?menu=riwayat-penggajian';
    </script>";
    exit;
}

$id_riwayat = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id_riwayat === false || $id_riwayat <= 0) {
    echo "<script>
        alert('ID riwayat penggajian tidak valid.');
        window.location.href = 'dashboard.php?menu=riwayat-penggajian';
    </script>";
    exit;
}

$stmt = $conn->prepare("DELETE FROM penggajian WHERE id = ?");
$stmt->bind_param("i", $id_riwayat);

if ($stmt->execute()) {
    $stmt->close();
    echo "<script>
        alert('Data riwayat penggajian berhasil dihapus.');
        window.location.href = 'dashboard.php?menu=riwayat-penggajian';
    </script>";
    exit;
} else {
    $stmt->close();
    echo "<script>
        alert('Gagal menghapus data riwayat penggajian.');
        window.location.href = 'dashboard.php?menu=riwayat-penggajian';
    </script>";
    exit;
}
?>
