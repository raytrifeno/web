<?php
// Koneksi Database Sederhana untuk Pemula
// Hospital Management System

// Auto-initialize database (create if not exists)
require_once __DIR__ . '/init_db.php';

// Setting database
$server = "localhost";     // Server database (biasanya localhost)
$username = "root";        // Username MySQL (default XAMPP: root)
$password = "";           // Password MySQL (default XAMPP: kosong)
$database = "hospital";   // Nama database

// Buat koneksi ke MySQL
$conn = mysqli_connect($server, $username, $password, $database);

// Cek apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set encoding ke UTF-8 untuk bahasa Indonesia
mysqli_set_charset($conn, "utf8");

// Sekarang hanya pakai mysqli saja (lebih sederhana untuk pemula)

// Fungsi sederhana untuk menjalankan query SELECT
function ambilData($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        die("Query gagal: " . mysqli_error($conn));
    }
    
    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    return $data;
}

// Fungsi sederhana untuk menjalankan query INSERT, UPDATE, DELETE
function jalankanQuery($query) {
    global $conn;
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        die("Query gagal: " . mysqli_error($conn));
    }
    
    return $result;
}

// Fungsi untuk escape string (mencegah SQL injection)
function bersihkanInput($data) {
    global $conn;
    return mysqli_real_escape_string($conn, $data);
}
?>

