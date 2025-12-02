<?php
session_start();
require_once '../../config/db.php';

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = $_POST['action'] ?? '';

if ($action == 'create') {
    $code = bersihkanInput($_POST['code']);
    $name = bersihkanInput($_POST['name']);
    $description = bersihkanInput($_POST['description'] ?? '');
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($code) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Kode dan nama harus diisi']);
        exit();
    }
    
    // Check if code already exists
    $check = ambilData("SELECT id FROM specializations WHERE code = '$code'");
    if (count($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'Kode spesialisasi sudah digunakan']);
        exit();
    }
    
    $query = "INSERT INTO specializations (code, name, description, is_active) 
              VALUES ('$code', '$name', '$description', '$isActive')";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Spesialisasi berhasil ditambahkan']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan spesialisasi']);
    }
}

elseif ($action == 'update') {
    $id = bersihkanInput($_POST['id']);
    $code = bersihkanInput($_POST['code']);
    $name = bersihkanInput($_POST['name']);
    $description = bersihkanInput($_POST['description'] ?? '');
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($id) || empty($code) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
        exit();
    }
    
    // Check if code already exists (exclude current record)
    $check = ambilData("SELECT id FROM specializations WHERE code = '$code' AND id != '$id'");
    if (count($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'Kode spesialisasi sudah digunakan']);
        exit();
    }
    
    $query = "UPDATE specializations SET 
              code = '$code',
              name = '$name',
              description = '$description',
              is_active = '$isActive'
              WHERE id = '$id'";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Spesialisasi berhasil diupdate']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupdate spesialisasi']);
    }
}

elseif ($action == 'delete') {
    $id = bersihkanInput($_POST['id']);
    
    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
        exit();
    }
    
    // Check if specialization is used by doctors
    $doctors = ambilData("SELECT COUNT(*) as total FROM doctors WHERE specialization_id = '$id'");
    if ($doctors[0]['total'] > 0) {
        echo json_encode(['success' => false, 'message' => 'Tidak dapat menghapus spesialisasi yang masih digunakan oleh ' . $doctors[0]['total'] . ' dokter']);
        exit();
    }
    
    $query = "DELETE FROM specializations WHERE id = '$id'";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Spesialisasi berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus spesialisasi']);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
}
?>
