<?php
session_start();
require_once '../../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Tidak ada izin akses']);
    exit();
}

$action = $_POST['action'] ?? '';

// CREATE SCHEDULE
if ($action == 'create') {
    $doctorId = bersihkanInput($_POST['doctor_id']);
    $dayOfWeek = bersihkanInput($_POST['day_of_week']);
    $timeSlot = bersihkanInput($_POST['time_slot']);
    $isAvailable = isset($_POST['is_available']) ? 1 : 0;
    
    if (empty($doctorId) || empty($dayOfWeek) || empty($timeSlot)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        exit();
    }
    
    // Check if schedule already exists
    $checkQuery = "SELECT id FROM doctor_schedules WHERE doctor_id = '$doctorId' AND day_of_week = '$dayOfWeek' AND time_slot = '$timeSlot'";
    $existing = ambilData($checkQuery);
    
    if (!empty($existing)) {
        echo json_encode(['success' => false, 'message' => 'Jadwal sudah ada untuk hari dan waktu yang sama']);
        exit();
    }
    
    $query = "INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, is_available) 
              VALUES ('$doctorId', '$dayOfWeek', '$timeSlot', '$isAvailable')";
    
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Jadwal berhasil ditambahkan']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan jadwal']);
    }
}

// UPDATE SCHEDULE
else if ($action == 'update') {
    $id = bersihkanInput($_POST['id']);
    $dayOfWeek = bersihkanInput($_POST['day_of_week']);
    $timeSlot = bersihkanInput($_POST['time_slot']);
    $isAvailable = isset($_POST['is_available']) ? 1 : 0;
    
    if (empty($id) || empty($dayOfWeek) || empty($timeSlot)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        exit();
    }
    
    $query = "UPDATE doctor_schedules SET 
              day_of_week = '$dayOfWeek', 
              time_slot = '$timeSlot', 
              is_available = '$isAvailable' 
              WHERE id = '$id'";
    
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Jadwal berhasil diperbarui']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui jadwal']);
    }
}

// DELETE SCHEDULE
else if ($action == 'delete') {
    $id = bersihkanInput($_POST['id']);
    
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
        exit();
    }
    
    $query = "DELETE FROM doctor_schedules WHERE id = '$id'";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Jadwal berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus jadwal']);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
}
?>
