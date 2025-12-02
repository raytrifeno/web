<?php
session_start();
require_once '../../config/db.php';

header('Content-Type: application/json');

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$admin_id = $_SESSION['admin_id'];
$action = $_POST['action'] ?? '';

// Upload profile photo
if ($action === 'upload_photo') {
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
        $upload_dir = '../../uploads/admins/';
        
        // Create directory if not exists
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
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
        $old_image = $admin['profile_image'] ?? '';
        
        // Delete old photo if exists
        if (!empty($old_image) && file_exists($upload_dir . $old_image)) {
            unlink($upload_dir . $old_image);
        }
        
        // Generate new filename
        $new_filename = 'admin_' . $admin_id . '_' . time() . '.' . $file_ext;
        $upload_path = $upload_dir . $new_filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            // Update database
            $query = "UPDATE admins SET profile_image = '$new_filename' WHERE id = '$admin_id'";
            $result = jalankanQuery($query);
            
            if ($result) {
                // Update session
                $_SESSION['admin_image'] = $new_filename;
                
                echo json_encode(['success' => true, 'message' => 'Foto profil berhasil diupload']);
            } else {
                // Delete uploaded file if database update fails
                if (file_exists($upload_path)) {
                    unlink($upload_path);
                }
                echo json_encode(['success' => false, 'message' => 'Gagal menyimpan ke database']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengupload file']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Tidak ada file yang diupload']);
    }
}

// Delete profile photo
elseif ($action === 'delete_photo') {
    // Get current admin data
    $admin = ambilData("SELECT profile_image FROM admins WHERE id = '$admin_id'")[0];
    $old_image = $admin['profile_image'] ?? '';
    
    // Delete photo file if exists
    if (!empty($old_image)) {
        $file_path = '../../uploads/admins/' . $old_image;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    // Update database to remove photo
    $query = "UPDATE admins SET profile_image = NULL WHERE id = '$admin_id'";
    $result = jalankanQuery($query);
    
    if ($result) {
        // Update session
        $_SESSION['admin_image'] = null;
        
        echo json_encode(['success' => true, 'message' => 'Foto profil berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus foto profil']);
    }
}

// Change password
elseif ($action === 'change_password') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    
    if (empty($current_password) || empty($new_password)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        exit();
    }
    
    // Validate new password length
    if (strlen($new_password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password baru minimal 6 karakter']);
        exit();
    }
    
    // Get current admin data
    $admin = ambilData("SELECT password FROM admins WHERE id = '$admin_id'")[0];
    
    // Verify current password
    if (!password_verify($current_password, $admin['password'])) {
        echo json_encode(['success' => false, 'message' => 'Password lama salah']);
        exit();
    }
    
    // Hash new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $hashed_password = bersihkanInput($hashed_password);
    
    // Update password
    $query = "UPDATE admins SET password = '$hashed_password' WHERE id = '$admin_id'";
    $result = jalankanQuery($query);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Password berhasil diubah']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengubah password']);
    }
}

// Delete account
elseif ($action === 'delete_account') {
    $password = $_POST['password'] ?? '';
    
    if (empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Password harus diisi']);
        exit();
    }
    
    // Get current admin data
    $admin = ambilData("SELECT password, profile_image FROM admins WHERE id = '$admin_id'")[0];
    
    // Verify password
    if (!password_verify($password, $admin['password'])) {
        echo json_encode(['success' => false, 'message' => 'Password salah']);
        exit();
    }
    
    // Delete profile photo if exists
    $old_image = $admin['profile_image'] ?? '';
    if (!empty($old_image)) {
        $file_path = '../../uploads/admins/' . $old_image;
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    // Delete admin account
    $query = "DELETE FROM admins WHERE id = '$admin_id'";
    $result = jalankanQuery($query);
    
    if ($result) {
        // Destroy session
        session_destroy();
        
        echo json_encode(['success' => true, 'message' => 'Akun berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus akun']);
    }
}

else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
