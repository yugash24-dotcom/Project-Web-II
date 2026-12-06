<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name("SESS_PENGGAJIAN_TERBARU");
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db = "db_penggajian_terbaru";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return "Rp " . number_format((float)$angka, 0, ',', '.');
    }
}

if (!function_exists('e')) {
    function e($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}
?>
