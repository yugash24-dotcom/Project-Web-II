<?php
require "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: form_tambah_karyawan.php");
    exit;
}

// Generate ID 5 digit berurutan mulai dari 00001 yang belum terpakai
$nomor = 1;
while (true) {
    $id = str_pad((string)$nomor, 5, "0", STR_PAD_LEFT);
    $cek = $conn->prepare("SELECT id FROM karyawan WHERE id = ?");
    $cek->bind_param("s", $id);
    $cek->execute();
    $cek->store_result();
    if ($cek->num_rows === 0) {
        $cek->close();
        break;
    }
    $cek->close();
    $nomor++;
}

$password = $_POST['password'] ?? '';
$nama = trim($_POST['nama'] ?? '');
$jabatan_pilihan = trim($_POST['jabatan'] ?? '');
$jabatan_lainnya = trim($_POST['jabatan_lainnya'] ?? '');

// Daftar gaji standar berdasarkan jabatan
$standar_gaji = [
    'Manager' => ['gaji' => 25000000, 'tunjangan' => 5000000],
    'Asisten Manager' => ['gaji' => 13000000, 'tunjangan' => 4500000],
    'HRD' => ['gaji' => 8000000, 'tunjangan' => 3000000],
    'Asisten HRD' => ['gaji' => 5500000, 'tunjangan' => 3500000],
    'Staf Administrasi' => ['gaji' => 6000000, 'tunjangan' => 2000000],
    'Satpam' => ['gaji' => 5000000, 'tunjangan' => 1000000],
    'Staf Junior' => ['gaji' => 5000000, 'tunjangan' => 1000000],
];

// Jika opsi jabatan adalah "Lainnya", gunakan input manual
if ($jabatan_pilihan === 'Lainnya') {
    $jabatan = $jabatan_lainnya;
    $gaji = filter_var($_POST['gaji_pokok'] ?? null, FILTER_VALIDATE_FLOAT);
    $tunjangan = filter_var($_POST['tunjangan'] ?? null, FILTER_VALIDATE_FLOAT);
} elseif (isset($standar_gaji[$jabatan_pilihan])) {
    $jabatan = $jabatan_pilihan;
    $gaji = (float)$standar_gaji[$jabatan_pilihan]['gaji'];
    $tunjangan = (float)$standar_gaji[$jabatan_pilihan]['tunjangan'];
} else {
    $jabatan = '';
    $gaji = false;
    $tunjangan = false;
}

if ($password === '' || $nama === '' || $jabatan === '' ||
    $gaji === false || $tunjangan === false ||
    $gaji < 0 || $tunjangan < 0) {
    echo "<script>
        alert('Data karyawan tidak valid.');
        window.location.href = 'form_tambah_karyawan.php';
    </script>";
    exit;
}

// Enkripsi password sebelum disimpan
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare(
    "INSERT INTO karyawan (id, password, nama, jabatan, gaji_pokok, tunjangan)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param("ssssdd", $id, $hashed_password, $nama, $jabatan, $gaji, $tunjangan);
$stmt->execute();

echo "<script>
    alert('Data karyawan berhasil disimpan! ID Karyawan Anda adalah: $id. Silakan login menggunakan ID tersebut.');
    window.location.href = 'index.php';
</script>";
exit;
?>
