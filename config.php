<?php
// Konfigurasi Database
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'db_kafe';

// Koneksi ke database
$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Fungsi untuk membersihkan input (mencegah SQL Injection)
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Fungsi format rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Fungsi untuk generate nomor order
function generate_nomor_order() {
    return "ORD" . date('Ymd') . rand(1000, 9999);
}
?>