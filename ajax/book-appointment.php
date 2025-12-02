<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    exit();
}

$userId = $_SESSION['user_id'];
$doctorId = $_POST['doctor_id'] ?? 0;
$appointmentDate = $_POST['appointment_date'] ?? '';
$timeSlot = $_POST['time_slot'] ?? '';

try {
    // Validate inputs
    if (empty($doctorId) || empty($appointmentDate) || empty($timeSlot)) {
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
        exit();
    }
    
    // Bersihkan input
    $doctorId = bersihkanInput($doctorId);
    $appointmentDate = bersihkanInput($appointmentDate);
    $timeSlot = bersihkanInput($timeSlot);
    
    // Cek apakah waktu sudah dibooking
    $cekSlot = ambilData("SELECT id FROM appointments 
                         WHERE doctor_id = '$doctorId' 
                         AND appointment_date = '$appointmentDate' 
                         AND time_slot = '$timeSlot' 
                         AND status != 'cancelled'");
    
    if (count($cekSlot) > 0) {
        echo json_encode(['success' => false, 'message' => 'Waktu ini sudah dibooking']);
        exit();
    }
    
    // Simpan janji temu ke database
    $query = "INSERT INTO appointments (user_id, doctor_id, appointment_date, time_slot, status, created_at) 
              VALUES ('$userId', '$doctorId', '$appointmentDate', '$timeSlot', 'pending', NOW())";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Janji temu berhasil dibuat']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal membuat janji temu']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
?>
