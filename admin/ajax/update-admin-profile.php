<?php
session_start();
require_once '../../config/db.php';

header('Content-Type: application/json');

// Cek login
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$admin_id = $_SESSION['admin_id'];
$action = $_POST['action'] ?? '';

if ($action == 'upload_photo') {
    if (!isset($_FILES['profile_photo']) || $_FILES['profile_photo']['error'] != 0) {
        echo json_encode(['success' => false, 'message' => 'Tidak ada file yang diupload']);
        exit();
    }
    
    $file = $_FILES['profile_photo'];
    $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    // Validate file type
    if (!in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
        echo json_encode(['success' => false, 'message' => 'Format file harus JPG atau PNG']);
        exit();
    }
    
    // Validate file size (2MB max)
    if ($file['size'] > 2 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'Ukuran file maksimal 2MB']);
        exit();
    }
    
    // Get current admin data
    $admin = ambilData("SELECT profile_image FROM admins WHERE id = '$admin_id'")[0];
    
    // Create upload directory if not exists
    $upload_dir = '../../uploads/admins/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Generate new filename
    $new_filename = 'admin_' . $admin_id . '_' . time() . '.' . $file_ext;
    $upload_path = $upload_dir . $new_filename;
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        // Delete old photo if exists
        if (!empty($admin['profile_image'])) {
            $old_file = $upload_dir . $admin['profile_image'];
            if (file_exists($old_file)) {
                unlink($old_file);
            }
        }
        
        // Update database
        $query = "UPDATE admins SET profile_image = '$new_filename' WHERE id = '$admin_id'";
        $berhasil = jalankanQuery($query);
        
        if ($berhasil) {
            $_SESSION['admin_image'] = $new_filename;
            echo json_encode(['success' => true, 'message' => 'Foto profil berhasil diupdate']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan ke database']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupload file']);
    }
}

elseif ($action == 'delete_photo') {
    // Get current admin data
    $admin = ambilData("SELECT profile_image FROM admins WHERE id = '$admin_id'")[0];
    
    // Delete file if exists
    if (!empty($admin['profile_image'])) {
        $file_path = '../../uploads/admins/' . $admin['profile_image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    // Update database
    $query = "UPDATE admins SET profile_image = NULL WHERE id = '$admin_id'";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        $_SESSION['admin_image'] = null;
        echo json_encode(['success' => true, 'message' => 'Foto profil berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus foto profil']);
    }
}

elseif ($action == 'change_password') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        exit();
    }
    
    if (strlen($newPassword) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter']);
        exit();
    }
    
    // Verify current password
    $admin = ambilData("SELECT password FROM admins WHERE id = '$admin_id'")[0];
    
    if (!password_verify($currentPassword, $admin['password'])) {
        echo json_encode(['success' => false, 'message' => 'Password lama tidak sesuai']);
        exit();
    }
    
    // Hash new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    // Update password
    $query = "UPDATE admins SET password = '$hashedPassword' WHERE id = '$admin_id'";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Password berhasil diubah']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengubah password']);
    }
}

elseif ($action == 'delete_account') {
    $password = $_POST['password'] ?? '';
    
    if (empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Password harus diisi']);
        exit();
    }
    
    // Verify password
    $admin = ambilData("SELECT password, profile_image FROM admins WHERE id = '$admin_id'")[0];
    
    if (!password_verify($password, $admin['password'])) {
        echo json_encode(['success' => false, 'message' => 'Password tidak sesuai']);
        exit();
    }
    
    // Delete profile photo if exists
    if (!empty($admin['profile_image'])) {
        $file_path = '../../uploads/admins/' . $admin['profile_image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    // Delete account
    $query = "DELETE FROM admins WHERE id = '$admin_id'";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        // Destroy session
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Akun berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus akun']);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Action tidak valid']);
}
?>
