<?php
session_start();
require_once '../../config/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Tidak ada izin akses']);
    exit();
}

// GET DETAIL USER
if (isset($_GET['action']) && $_GET['action'] === 'detail') {
    $id = bersihkanInput($_GET['id']);
    
    $query = "SELECT * FROM users WHERE id = '$id'";
    $result = ambilData($query);
    
    if (!empty($result)) {
        echo json_encode(['success' => true, 'user' => $result[0]]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
    }
    exit();
}

// TOGGLE USER STATUS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'toggle') {
        $id = bersihkanInput($_POST['id']);
        $status = bersihkanInput($_POST['status']);
        
        $query = "UPDATE users SET is_active = '$status' WHERE id = '$id'";
        $berhasil = jalankanQuery($query);
        
        if ($berhasil) {
            $statusText = $status == 1 ? 'diaktifkan' : 'dinonaktifkan';
            echo json_encode(['success' => true, 'message' => "User berhasil $statusText"]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengubah status user']);
        }
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
?>
