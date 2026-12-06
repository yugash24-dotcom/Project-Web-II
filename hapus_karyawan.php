<?php
require "koneksi.php";

if (!isset($_SESSION['karyawan_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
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
        alert('Akses ditolak! Hanya Manager, HRD, dan Staf Administrasi yang dapat menghapus data karyawan.');
        window.location.href = 'dashboard.php';
    </script>";
    exit;
}

$id = trim($_POST['id'] ?? '');

if ($id === '') {
    exit("ID karyawan tidak valid.");
}

// Mulai transaksi agar penghapusan data aman dan tuntas
$conn->begin_transaction();

try {
    // 1. Hapus riwayat penggajian karyawan tersebut (jika ada) agar tidak terblokir Foreign Key
    $stmt_gaji = $conn->prepare("DELETE FROM penggajian WHERE karyawan_id = ?");
    $stmt_gaji->bind_param("s", $id);
    $stmt_gaji->execute();
    $stmt_gaji->close();

    // 2. Hapus seluruh data karyawan (id, password, nama, jabatan, gaji_pokok, tunjangan)
    $stmt_karyawan = $conn->prepare("DELETE FROM karyawan WHERE id = ?");
    $stmt_karyawan->bind_param("s", $id);
    $stmt_karyawan->execute();
    $stmt_karyawan->close();

    $conn->commit();

    // Jika akun yang dihapus adalah akun yang sedang login, otomatis logout
    if (isset($_SESSION['karyawan_id']) && $_SESSION['karyawan_id'] === $id) {
        session_unset();
        session_destroy();
        echo "<script>
            alert('Data akun Anda telah dihapus.');
            window.location.href = 'index.php';
        </script>";
        exit;
    }

    echo "<script>
        alert('Seluruh data karyawan berhasil dihapus.');
        window.location.href = 'dashboard.php';
    </script>";
    exit;

} catch (Exception $e) {
    $conn->rollback();
    echo "<script>
        alert('Gagal menghapus data karyawan.');
        window.location.href = 'dashboard.php';
    </script>";
    exit;
}
?>
