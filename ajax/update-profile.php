<?php
// File untuk update profil user (info, foto, password, hapus akun)
session_start();
require_once '../config/db.php';

// Set response sebagai JSON
header('Content-Type: application/json');

// Cek apakah user sudah login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] != true) {
    echo json_encode(['success' => false, 'message' => 'Tidak ada izin akses']);
    exit();
}

$action = $_POST['action'];
$userId = $_SESSION['user_id'];

// UPDATE INFO PROFIL
if ($action == 'update_info') {
    
    // Ambil data dari form
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $birthDate = $_POST['birth_date'];
    $address = $_POST['address'];
    $bloodType = $_POST['blood_type'];
    $allergies = $_POST['allergies'];
    $emergencyContact = $_POST['emergency_contact'];
    
    // Bersihkan input
    $name = bersihkanInput($name);
    $phone = bersihkanInput($phone);
    $birthDate = bersihkanInput($birthDate);
    $address = bersihkanInput($address);
    $bloodType = bersihkanInput($bloodType);
    $allergies = bersihkanInput($allergies);
    $emergencyContact = bersihkanInput($emergencyContact);
    
    // Update database
    $query = "UPDATE users SET 
              name = '$name', 
              phone = '$phone', 
              birth_date = '$birthDate', 
              address = '$address', 
              blood_type = '$bloodType', 
              allergies = '$allergies', 
              emergency_contact = '$emergencyContact'
              WHERE id = '$userId'";
    
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        // Update nama di session juga
        $_SESSION['user_name'] = $name;
        echo json_encode(['success' => true, 'message' => 'Informasi berhasil diperbarui']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui informasi']);
    }
}

// UPLOAD FOTO PROFIL
else if ($action == 'upload_photo') {
    
    // Cek apakah ada file yang diupload
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] != 0) {
        echo json_encode(['success' => false, 'message' => 'Error saat upload file']);
        exit();
    }
    
    $file = $_FILES['photo'];
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    
    // Cek ukuran file (max 2MB)
    if ($fileSize > 2000000) {
        echo json_encode(['success' => false, 'message' => 'Ukuran file terlalu besar (max 2MB)']);
        exit();
    }
    
    // Cek tipe file
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    if (!in_array($fileExt, $allowedTypes)) {
        echo json_encode(['success' => false, 'message' => 'Tipe file tidak diizinkan (jpg, jpeg, png, gif)']);
        exit();
    }
    
    // Buat nama file unik
    $newFileName = 'user_' . $userId . '_' . time() . '.' . $fileExt;
    $uploadPath = '../uploads/users/';
    
    // Buat folder jika belum ada
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0777, true);
    }
    
    // Upload file
    if (move_uploaded_file($fileTmpName, $uploadPath . $newFileName)) {
        
        // Hapus foto lama jika ada
        $dataLama = ambilData("SELECT profile_image FROM users WHERE id = '$userId'");
        if (count($dataLama) > 0 && !empty($dataLama[0]['profile_image'])) {
            $fotoLama = '../uploads/users/' . $dataLama[0]['profile_image'];
            if (file_exists($fotoLama)) {
                unlink($fotoLama);
            }
        }
        
        // Update database dengan nama file foto baru
        $query = "UPDATE users SET profile_image = '$newFileName' WHERE id = '$userId'";
        $berhasil = jalankanQuery($query);
        
        if ($berhasil) {
            // Update session juga
            $_SESSION['user_image'] = $newFileName;
            echo json_encode(['success' => true, 'message' => 'Foto berhasil diupload', 'image_url' => 'uploads/users/' . $newFileName]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan foto ke database']);
        }
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengupload file']);
    }
}

// GANTI PASSWORD
else if ($action == 'change_password') {
    
    // Ambil data dari form
    $currentPassword = isset($_POST['current_password']) ? $_POST['current_password'] : $_POST['old_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validasi input
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        echo json_encode(['success' => false, 'message' => 'Semua field harus diisi']);
        exit();
    }
    
    if ($newPassword != $confirmPassword) {
        echo json_encode(['success' => false, 'message' => 'Password baru tidak cocok']);
        exit();
    }
    
    if (strlen($newPassword) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password minimal 6 karakter']);
        exit();
    }
    
    // Ambil password lama dari database
    $userData = ambilData("SELECT password FROM users WHERE id = '$userId'");
    if (count($userData) == 0) {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
        exit();
    }
    
    $storedPassword = $userData[0]['password'];
    
    // Cek password lama
    if (!password_verify($currentPassword, $storedPassword)) {
        echo json_encode(['success' => false, 'message' => 'Password lama salah']);
        exit();
    }
    
    // Cek apakah password baru sama dengan yang lama
    if (password_verify($newPassword, $storedPassword)) {
        echo json_encode(['success' => false, 'message' => 'Password baru harus berbeda dari password lama']);
        exit();
    }
    
    // Hash password baru
    $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    // Update database
    $query = "UPDATE users SET password = '$hashedNewPassword' WHERE id = '$userId'";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        echo json_encode(['success' => true, 'message' => 'Password berhasil diubah']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengubah password']);
    }
}

// HAPUS AKUN
else if ($action == 'delete_account') {
    
    $password = $_POST['password'];
    
    if (empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Password diperlukan untuk menghapus akun']);
        exit();
    }
    
    // Ambil password dari database
    $userData = ambilData("SELECT password, profile_image FROM users WHERE id = '$userId'");
    if (count($userData) == 0) {
        echo json_encode(['success' => false, 'message' => 'User tidak ditemukan']);
        exit();
    }
    
    $storedPassword = $userData[0]['password'];
    $profileImage = $userData[0]['profile_image'];
    
    // Cek password
    if (!password_verify($password, $storedPassword)) {
        echo json_encode(['success' => false, 'message' => 'Password salah']);
        exit();
    }
    
    // Hapus foto profil jika ada
    if (!empty($profileImage) && $profileImage !== 'default-avatar.png') {
        $fotoPath = '../uploads/users/' . $profileImage;
        if (file_exists($fotoPath)) {
            unlink($fotoPath);
        }
    }
    
    // Hapus akun dari database
    $query = "DELETE FROM users WHERE id = '$userId'";
    $berhasil = jalankanQuery($query);
    
    if ($berhasil) {
        // Hapus session
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Akun berhasil dihapus']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus akun']);
    }
}

// AKSI TIDAK DIKENAL
else {
    echo json_encode(['success' => false, 'message' => 'Aksi tidak valid']);
}
?>