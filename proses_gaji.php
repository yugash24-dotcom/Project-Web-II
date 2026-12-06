<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$id = trim($_POST['karyawan_id'] ?? '');
$potongan = filter_var($_POST['potongan'] ?? null, FILTER_VALIDATE_FLOAT);
$tanggal = $_POST['tanggal'] ?? '';

$date = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);

if ($id === '' || $potongan === false || $potongan < 0 ||
    !$date || $date->format('Y-m-d') !== $tanggal) {
    exit("Data penggajian tidak valid.");
}

// Larangan proses penggajian pada bulan ke-12 (Desember) untuk semua karyawan
if ((int)$date->format('n') === 12) {
    echo "<script>
        alert('Proses penggajian tidak dapat dilakukan pada bulan 12 (Desember)!');
        window.location.href = 'dashboard.php?menu=proses-penggajian';
    </script>";
    exit;
}

// Cek apakah karyawan sudah digaji pada bulan dan tahun yang sama
$cek_gaji = $conn->prepare(
    "SELECT id FROM penggajian 
    WHERE karyawan_id = ? 
    AND YEAR(tanggal) = YEAR(?) 
    AND MONTH(tanggal) = MONTH(?)"
);
$cek_gaji->bind_param("sss", $id, $tanggal, $tanggal);
$cek_gaji->execute();
$cek_gaji->store_result();

if ($cek_gaji->num_rows > 0) {
    echo "<script>
        alert('Gaji telah diambil pada bulan ini');
        window.location.href = 'dashboard.php?menu=proses-penggajian';
    </script>";
    exit;
}
$cek_gaji->close();

$stmt = $conn->prepare("SELECT gaji_pokok, tunjangan FROM karyawan WHERE id = ?");
$stmt->bind_param("s", $id);
$stmt->execute();
$karyawan = $stmt->get_result()->fetch_assoc();

if (!$karyawan) {
    exit("Karyawan tidak ditemukan.");
}

$gaji_pokok = (float)$karyawan['gaji_pokok'];
$tunjangan = (float)$karyawan['tunjangan'];

if ($potongan > $gaji_pokok + $tunjangan) {
    echo "<script>
        alert('Potongan melebihi total gaji.');
        window.location.href = 'dashboard.php?menu=proses-penggajian';
    </script>";
    exit;
}

$gaji_bersih = $gaji_pokok + $tunjangan - $potongan;

$simpan = $conn->prepare(
    "INSERT INTO penggajian (karyawan_id, tanggal, gaji_pokok, tunjangan, potongan, gaji_bersih)
    VALUES (?, ?, ?, ?, ?, ?)"
);
$simpan->bind_param("ssdddd", $id, $tanggal, $gaji_pokok, $tunjangan, $potongan, $gaji_bersih);
$simpan->execute();

header("Location: dashboard.php?menu=riwayat-penggajian");
exit;
?>
