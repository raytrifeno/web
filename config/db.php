<?php
// Koneksi Database Sederhana untuk Pemula
// Hospital Management System

// Auto-initialize database (create if not exists) - only if MySQL is running
@include_once __DIR__ . '/init_db.php';

// Setting database
$server = "localhost";     // Server database (biasanya localhost)
$username = "root";        // Username MySQL (default XAMPP: root)
$password = "";           // Password MySQL (default XAMPP: kosong)
$database = "hospital";   // Nama database

// Suppress warnings and handle connection error gracefully
@mysqli_report(MYSQLI_REPORT_OFF);

// Buat koneksi ke MySQL
$conn = @mysqli_connect($server, $username, $password, $database);

// Cek apakah koneksi berhasil
if (!$conn) {
    $error_msg = mysqli_connect_error();
    $error_code = mysqli_connect_errno();
    
    // Check if it's a connection refused error (MySQL not running)
    if ($error_code === 2002 || $error_code === 2003) {
        die("
        <div style='font-family: Arial; max-width: 600px; margin: 100px auto; padding: 30px; background: #fee; border-left: 5px solid #c00; border-radius: 8px;'>
            <h2 style='color: #c00; margin-top: 0;'>⚠️ MySQL Server Tidak Berjalan</h2>
            <p style='color: #333; line-height: 1.6;'>
                Silakan start <strong>MySQL</strong> di XAMPP Control Panel terlebih dahulu.
            </p>
            <ol style='color: #555;'>
                <li>Buka XAMPP Control Panel</li>
                <li>Klik tombol <strong>Start</strong> pada MySQL</li>
                <li>Tunggu hingga status berubah menjadi hijau</li>
                <li>Refresh halaman ini</li>
            </ol>
            <p style='color: #666; font-size: 12px; margin-top: 20px; padding-top: 10px; border-top: 1px solid #ddd;'>
                Error: $error_msg
            </p>
        </div>
        ");
    }
    
    die("Koneksi database gagal: " . $error_msg);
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

