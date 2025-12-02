<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$appointmentId = $_POST['appointment_id'] ?? 0;
$userId = $_SESSION['user_id'];

$appointmentId = bersihkanInput($appointmentId);
$userId = bersihkanInput($userId);

$cekJanji = ambilData("SELECT id FROM appointments WHERE id = '$appointmentId' AND user_id = '$userId'");

if (count($cekJanji) == 0) {
    echo json_encode(['success' => false, 'message' => 'Janji temu tidak ditemukan']);
    exit();
}

// Batalkan janji temu
$query = "UPDATE appointments SET status = 'cancelled' WHERE id = '$appointmentId'";
$berhasil = jalankanQuery($query);

if ($berhasil) {
    echo json_encode(['success' => true, 'message' => 'Janji temu berhasil dibatalkan']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal membatalkan janji temu']);
}
