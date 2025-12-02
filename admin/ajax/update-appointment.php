<?php
session_start();
require_once '../../config/db.php';

// Clear any previous output
ob_clean();
header('Content-Type: application/json');

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] != true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_id = $_POST['appointment_id'] ?? '';
    $status = $_POST['status'] ?? '';
    
    // Validasi input
    if (empty($appointment_id) || empty($status)) {
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
        exit();
    }
    
    // Validasi status yang diperbolehkan
    $allowed_status = ['pending', 'completed', 'cancelled'];
    if (!in_array($status, $allowed_status)) {
        echo json_encode(['success' => false, 'message' => 'Status tidak valid']);
        exit();
    }
    
    $appointment_id = bersihkanInput($appointment_id);
    $status = bersihkanInput($status);
    
    $query = "UPDATE appointments SET status = '$status' WHERE id = '$appointment_id'";
    
    if (jalankanQuery($query)) {
        $status_text = $status === 'completed' ? 'selesai' : ($status === 'cancelled' ? 'dibatalkan' : 'pending');
        echo json_encode([
            'success' => true, 
            'message' => "Status janji temu berhasil diubah menjadi $status_text"
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengubah status janji temu']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
exit();
?>
