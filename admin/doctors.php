<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit();
}

$pageTitle = "Kelola Dokter";

// Ambil data spesialisasi untuk dropdown
$specs = ambilData("SELECT * FROM specializations WHERE is_active = 1 ORDER BY name");

// Ambil semua data dokter dengan spesialisasinya
$query_dokter = "SELECT d.*, s.name as specialty_name 
                 FROM doctors d 
                 LEFT JOIN specializations s ON d.specialization_id = s.id 
                 ORDER BY d.name";
$doctors = ambilData($query_dokter);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Hospital Admin</title>
    <link rel="icon" type="image/png" href="../assets/logo-alt.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="../assets/js/main.js"></script>
</head>
<body class="bg-gray-100">
    <?php include 'includes/sidebar.php'; ?>

    <div class="ml-0 lg:ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="px-4 sm:px-6 lg:px-8 py-4 lg:py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Kelola Dokter</h1>
                        <p class="text-gray-600 mt-1 text-sm lg:text-base">Tambah, edit, dan hapus data dokter</p>
                    </div>
                    <button onclick="toggleAddForm()" class="bg-[#00c652] text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg hover:bg-[#00b349] transition-colors cursor-pointer whitespace-nowrap">
                        <i data-lucide="plus" class="w-5 h-5 inline mr-2"></i><span class="text-sm sm:text-base">Tambah Dokter</span>
                    </button>
                </div>
            </div>
        </header>

        <main class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

        <?php
        $message = '';
        $error = '';
        $editDoctor = null;

        // Proses form submission
        if ($_POST) {
            $action = $_POST['action'];
            
            if ($action == 'create') {
                $name = $_POST['name'];
                $specId = $_POST['specialization_id'];
                $experience = $_POST['experience'];
                $location = $_POST['location'];
                $email = $_POST['email'] ?? '';
                $phone = $_POST['phone'] ?? '';
                $about = $_POST['about'] ?? '';
                $isActive = isset($_POST['is_active']) ? 1 : 0;
                
                if (!empty($name) && !empty($specId) && !empty($experience) && !empty($location)) {
                    $name = bersihkanInput($name);
                    $location = bersihkanInput($location);
                    
                    // Handle file upload
                    $image = '';
                    if (isset($_FILES['doctor_photo']) && $_FILES['doctor_photo']['error'] == 0) {
                        $upload_dir = '../uploads/doctors/';
                        
                        // Create directory if it doesn't exist
                        if (!file_exists($upload_dir)) {
                            mkdir($upload_dir, 0755, true);
                        }
                        
                        $file = $_FILES['doctor_photo'];
                        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                        
                        // Check file type
                        if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                            // Check file size (2MB max)
                            if ($file['size'] <= 2 * 1024 * 1024) {
                                $new_filename = 'doctor_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                                $upload_path = $upload_dir . $new_filename;
                                
                                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                                    $image = 'uploads/doctors/' . $new_filename;
                                } else {
                                    $error = 'Gagal mengupload foto';
                                }
                            } else {
                                $error = 'Ukuran file maksimal 2MB';
                            }
                        } else {
                            $error = 'Format file harus JPG atau PNG';
                        }
                    }
                    
                    // If no photo uploaded, use avatar
                    if (empty($image) && empty($error)) {
                        $nama_untuk_avatar = str_replace(' ', '+', $name);
                        $image = 'https://ui-avatars.com/api/?name=' . $nama_untuk_avatar . '&background=00c652&color=ffffff&size=200';
                    }
                    
                    if (empty($error)) {
                        $about = bersihkanInput($about);
                        $email = bersihkanInput($email);
                        $phone = bersihkanInput($phone);
                        $query = "INSERT INTO doctors (name, specialization_id, experience, location, email, phone, about, image, is_active) 
                                  VALUES ('$name', '$specId', '$experience', '$location', '$email', '$phone', '$about', '$image', '$isActive')";
                        $berhasil = jalankanQuery($query);
                        
                        if ($berhasil) {
                            // Get the newly inserted doctor ID
                            global $conn;
                            $newDoctorId = mysqli_insert_id($conn);
                            $message = 'Dokter berhasil ditambahkan';
                            
                            // Use JavaScript redirect to avoid header issues
                            echo "<script>window.location.href='doctors.php?edit=$newDoctorId&new=1';</script>";
                            exit();
                        } else {
                            $error = 'Gagal menambahkan dokter';
                        }
                    }
                } else {
                    $error = 'Semua field harus diisi';
                }
            }
            
            elseif ($action == 'update') {
                $id = $_POST['id'];
                $name = $_POST['name'];
                $specId = $_POST['specialization_id'];
                $experience = $_POST['experience'];
                $location = $_POST['location'];
                $email = $_POST['email'] ?? '';
                $phone = $_POST['phone'] ?? '';
                $about = $_POST['about'] ?? '';
                $isActive = isset($_POST['is_active']) ? 1 : 0;
                
                if (!empty($name) && !empty($specId) && !empty($experience) && !empty($location)) {
                    $name = bersihkanInput($name);
                    $location = bersihkanInput($location);
                    $id = bersihkanInput($id);
                    
                    // Get current doctor data
                    $currentData = ambilData("SELECT image FROM doctors WHERE id = '$id'");
                    $currentImage = $currentData[0]['image'];
                    $image = $currentImage; // Keep current image by default
                    
                    // Handle file upload
                    if (isset($_FILES['doctor_photo']) && $_FILES['doctor_photo']['error'] == 0) {
                        $upload_dir = '../uploads/doctors/';
                        
                        // Create directory if it doesn't exist
                        if (!file_exists($upload_dir)) {
                            mkdir($upload_dir, 0755, true);
                        }
                        
                        $file = $_FILES['doctor_photo'];
                        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                        
                        // Check file type
                        if (in_array($file_ext, ['jpg', 'jpeg', 'png'])) {
                            // Check file size (2MB max)
                            if ($file['size'] <= 2 * 1024 * 1024) {
                                $new_filename = 'doctor_' . time() . '_' . rand(1000, 9999) . '.' . $file_ext;
                                $upload_path = $upload_dir . $new_filename;
                                
                                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                                    // Delete old uploaded file if exists (not avatar URL)
                                    if (!empty($currentImage) && strpos($currentImage, 'uploads/doctors/') === 0) {
                                        $old_file = '../' . $currentImage;
                                        if (file_exists($old_file)) {
                                            unlink($old_file);
                                        }
                                    }
                                    $image = 'uploads/doctors/' . $new_filename;
                                } else {
                                    $error = 'Gagal mengupload foto';
                                }
                            } else {
                                $error = 'Ukuran file maksimal 2MB';
                            }
                        } else {
                            $error = 'Format file harus JPG atau PNG';
                        }
                    }
                    
                    if (empty($error)) {
                        $about = bersihkanInput($about);
                        $email = bersihkanInput($email);
                        $phone = bersihkanInput($phone);
                        $query = "UPDATE doctors SET 
                                  name = '$name', 
                                  specialization_id = '$specId', 
                                  experience = '$experience', 
                                  location = '$location', 
                                  email = '$email', 
                                  phone = '$phone', 
                                  about = '$about', 
                                  image = '$image', 
                                  is_active = '$isActive'
                                  WHERE id = '$id'";
                        $berhasil = jalankanQuery($query);
                        
                        if ($berhasil) {
                            $message = 'Data dokter berhasil diupdate';
                        } else {
                            $error = 'Gagal mengupdate data dokter';
                        }
                    }
                } else {
                    $error = 'Semua field harus diisi';
                }
            }
            
            elseif ($action == 'delete') {
                $id = $_POST['id'];
                $id = bersihkanInput($id);
                
                // Get doctor image first to delete file
                $doctorData = ambilData("SELECT image FROM doctors WHERE id = '$id'");
                if (count($doctorData) > 0) {
                    $doctorImage = $doctorData[0]['image'];
                    
                    // Delete doctor from database (CASCADE will delete education records)
                    $query = "DELETE FROM doctors WHERE id = '$id'";
                    $berhasil = jalankanQuery($query);
                    
                    if ($berhasil) {
                        // Delete uploaded photo file if exists
                        if (!empty($doctorImage) && strpos($doctorImage, 'uploads/doctors/') === 0) {
                            $file_path = '../' . $doctorImage;
                            if (file_exists($file_path)) {
                                unlink($file_path);
                            }
                        }
                        $message = 'Dokter berhasil dihapus';
                    } else {
                        $error = 'Gagal menghapus dokter';
                    }
                } else {
                    $error = 'Dokter tidak ditemukan';
                }
            }
            
            // Refresh data after operation
            $doctors = ambilData($query_dokter);
        }

        // Check for edit mode
        if (isset($_GET['edit'])) {
            $editId = bersihkanInput($_GET['edit']);
            $editData = ambilData("SELECT * FROM doctors WHERE id = '$editId'");
            if (count($editData) > 0) {
                $editDoctor = $editData[0];
            }
        }
        ?>

        <!-- Message/Error Display -->
        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= $message ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- New Doctor Success Message -->
        <?php if (isset($_GET['new']) && $editDoctor): ?>
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-6 py-4 rounded-lg mb-4">
                <div class="flex items-start gap-3">
                    <i data-lucide="check-circle" class="w-6 h-6 mt-0.5"></i>
                    <div class="flex-1">
                        <h3 class="font-bold mb-1">Dokter berhasil ditambahkan!</h3>
                        <p class="text-sm mb-3">Data dokter <strong><?= htmlspecialchars($editDoctor['name']) ?></strong> telah tersimpan.</p>
                        <button type="button" onclick="window.location.href='doctor-education.php?doctor_id=<?= $editDoctor['id'] ?>'" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors cursor-pointer text-sm">
                            <i data-lucide="graduation-cap" class="w-4 h-4 inline mr-1"></i>
                            Tambah Riwayat Pendidikan Sekarang
                        </button>
                        <button type="button" onclick="window.location.href='doctors.php'" class="ml-2 border border-blue-600 text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors cursor-pointer text-sm">
                            Nanti Saja
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Add/Edit Form -->
        <div id="doctorForm" class="bg-white rounded-2xl shadow-lg p-8 mb-6" style="display: <?= ($_POST || $editDoctor) ? 'block' : 'none' ?>;">
            <h2 class="text-2xl font-bold text-gray-900 mb-6"><?= $editDoctor ? 'Edit Dokter' : 'Tambah Dokter Baru' ?></h2>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="<?= $editDoctor ? 'update' : 'create' ?>">
                <?php if ($editDoctor): ?>
                    <input type="hidden" name="id" value="<?= $editDoctor['id'] ?>">
                <?php endif; ?>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Nama Dokter *</label>
                        <input type="text" name="name" required value="<?= $editDoctor ? $editDoctor['name'] : '' ?>" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Spesialisasi *</label>
                        <select name="specialization_id" required class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                            <option value="">Pilih Spesialisasi</option>
                            <?php 
                            for ($i = 0; $i < count($specs); $i++) {
                                $selected = ($editDoctor && $editDoctor['specialization_id'] == $specs[$i]['id']) ? 'selected' : '';
                                echo '<option value="' . $specs[$i]['id'] . '" ' . $selected . '>' . $specs[$i]['name'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Pengalaman (tahun) *</label>
                    <input type="number" name="experience" required min="0" value="<?= $editDoctor ? $editDoctor['experience'] : '' ?>" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Lokasi *</label>
                    <input type="text" name="location" required value="<?= $editDoctor ? $editDoctor['location'] : '' ?>" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="<?= $editDoctor ? htmlspecialchars($editDoctor['email'] ?? '') : '' ?>" placeholder="dokter@hospital.com" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="tel" name="phone" value="<?= $editDoctor ? htmlspecialchars($editDoctor['phone'] ?? '') : '' ?>" placeholder="08123456789" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Foto Dokter (Opsional)</label>
                    
                    <!-- Preview Area -->
                    <div class="mb-4">
                        <div id="photoPreview" class="w-24 h-24 rounded-full overflow-hidden border-2 border-gray-200 bg-gray-50 flex items-center justify-center">
                            <?php if ($editDoctor && !empty($editDoctor['image'])): ?>
                                <?php
                                $edit_image_path = $editDoctor['image'];
                                if (strpos($edit_image_path, 'uploads/doctors/') === 0) {
                                    $edit_image_path = '../' . $edit_image_path;
                                }
                                ?>
                                <img id="previewImg" src="<?= $edit_image_path ?>" alt="Preview" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div id="previewPlaceholder" class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                                    <i data-lucide="camera" class="w-8 h-8 text-gray-400"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">Preview foto dokter</p>
                    </div>
                    
                    <!-- File Input -->
                    <div class="relative">
                        <input type="file" id="doctorPhotoInput" name="doctor_photo" accept="image/jpeg,image/jpg,image/png" 
                               class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none"
                               onchange="previewDoctorPhoto(this)">
                        <button type="button" onclick="clearPhotoPreview()" 
                                class="absolute right-2 top-2 text-gray-400 hover:text-red-500 transition-colors">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    
                    <small class="text-gray-500">Format: JPG, PNG. Maksimal 2MB.</small>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Tentang Dokter</label>
                    <textarea name="about" rows="4" placeholder="Deskripsi singkat tentang dokter, keahlian, dan pengalaman..." class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none resize-vertical"><?= $editDoctor ? htmlspecialchars($editDoctor['about'] ?? '') : '' ?></textarea>
                </div>

                <!-- Pendidikan Section -->
                <?php if ($editDoctor): ?>
                <div class="border-t-2 border-gray-200 pt-6 mt-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Riwayat Pendidikan</h3>
                        <button type="button" onclick="window.location.href='doctor-education.php?doctor_id=<?= $editDoctor['id'] ?>'" class="text-[#00c652] hover:text-[#00b349] flex items-center gap-2 cursor-pointer">
                            <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                            Kelola Pendidikan
                        </button>
                    </div>
                    
                    <?php
                    // Ambil data pendidikan dokter
                    $educations = ambilData("SELECT * FROM doctor_education WHERE doctor_id = '{$editDoctor['id']}' ORDER BY display_order ASC, year_start DESC");
                    ?>
                    
                    <?php if (count($educations) > 0): ?>
                        <div class="space-y-3">
                            <?php foreach ($educations as $edu): ?>
                                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-900"><?= htmlspecialchars($edu['institution']) ?></h4>
                                            <p class="text-sm text-gray-600"><?= htmlspecialchars($edu['degree'] ?? '') ?></p>
                                            <p class="text-xs text-gray-500 mt-1">
                                                <?= $edu['year_start'] ?> - <?= $edu['year_end'] ?? 'Sekarang' ?>
                                            </p>
                                            <?php if (!empty($edu['description'])): ?>
                                                <p class="text-sm text-gray-600 mt-2"><?= htmlspecialchars($edu['description']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-gray-50 p-6 rounded-lg text-center">
                            <i data-lucide="graduation-cap" class="w-12 h-12 text-gray-400 mx-auto mb-2"></i>
                            <p class="text-gray-500">Belum ada riwayat pendidikan</p>
                            <button type="button" onclick="window.location.href='doctor-education.php?doctor_id=<?= $editDoctor['id'] ?>'" class="mt-3 text-[#00c652] hover:text-[#00b349] cursor-pointer">
                                Tambah Pendidikan
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_active" <?= (!$editDoctor || $editDoctor['is_active']) ? 'checked' : '' ?> class="w-4 h-4 text-[#00c652] rounded">
                        <span class="text-gray-700">Aktif</span>
                    </label>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="hideForm()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#00c652] text-white rounded-lg hover:bg-[#00b349] cursor-pointer">
                        <?= $editDoctor ? 'Update' : 'Simpan' ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Doctors Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Foto</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Spesialisasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pengalaman</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($doctors as $doc): ?>
                        <tr>
                            <td class="px-6 py-4">
                                <?php
                                // Tampilkan foto dokter dengan path yang benar
                                $foto_dokter = $doc['image'];
                                
                                if (!empty($foto_dokter)) {
                                    // Jika ada foto, sesuaikan path untuk admin directory
                                    if (strpos($foto_dokter, 'uploads/doctors/') === 0) {
                                        // File upload lokal, tambah ../ untuk admin directory
                                        $image_path = '../' . $foto_dokter;
                                    } elseif (strpos($foto_dokter, 'http') === 0) {
                                        // URL eksternal atau avatar URL
                                        $image_path = $foto_dokter;
                                    } else {
                                        // Fallback path
                                        $image_path = $foto_dokter;
                                    }
                                    echo '<img src="' . $image_path . '" alt="' . $doc['name'] . '" class="w-12 h-12 rounded-full object-cover" onerror="this.style.display=\'none\'; this.nextElementSibling.style.display=\'flex\';">';
                                    echo '<div class="w-12 h-12 rounded-full bg-[#00c652] text-white items-center justify-center font-bold" style="display: none;">' . strtoupper($doc['name'][0]) . '</div>';
                                } else {
                                    // Jika tidak ada foto, buat avatar dengan inisial nama
                                    $huruf_pertama = strtoupper($doc['name'][0]);
                                    echo '<div class="w-12 h-12 rounded-full bg-[#00c652] text-white flex items-center justify-center font-bold">' . $huruf_pertama . '</div>';
                                }
                                ?>
                            </td>
                            <td class="px-6 py-4 font-medium"><?= htmlspecialchars($doc['name']) ?></td>
                            <td class="px-6 py-4"><?= htmlspecialchars($doc['specialty_name']) ?></td>
                            <td class="px-6 py-4"><?= $doc['experience'] ?> tahun</td>
                            <td class="px-6 py-4"><?= htmlspecialchars($doc['location']) ?></td>
                            <td class="px-6 py-4">
                                <?php if ($doc['is_active'] == 1): ?>
                                    <span class="px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                                <?php else: ?>
                                    <span class="px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4">
                                <a href="doctors.php?edit=<?= $doc['id'] ?>" class="text-blue-600 hover:text-blue-700 mr-3 cursor-pointer">Edit</a>
                                <button type="button" onclick="confirmDeleteDoctor(<?= $doc['id'] ?>)" class="text-red-600 hover:text-red-700 cursor-pointer">Hapus</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function toggleAddForm() {
            const form = document.getElementById('doctorForm');
            if (form.style.display === 'none' || form.style.display === '') {
                form.style.display = 'block';
                // Reset preview when opening add form
                if (!document.querySelector('input[name="id"]').value) {
                    resetPhotoPreview();
                }
            } else {
                form.style.display = 'none';
            }
        }

        function hideForm() {
            document.getElementById('doctorForm').style.display = 'none';
            window.location.href = 'doctors.php'; // Clear edit mode
        }

        // Live preview foto dokter
        function previewDoctorPhoto(input) {
            const file = input.files[0];
            const preview = document.getElementById('photoPreview');
            const previewImg = document.getElementById('previewImg');
            const placeholder = document.getElementById('previewPlaceholder');
            
            if (file) {
                // Validasi file
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                if (!validTypes.includes(file.type)) {
                    showToast('Format file harus JPG atau PNG!', 'error');
                    clearPhotoPreview();
                    return;
                }
                
                if (file.size > maxSize) {
                    showToast('Ukuran file maksimal 2MB!', 'error');
                    clearPhotoPreview();
                    return;
                }
                
                // Buat preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Hapus placeholder jika ada
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                    
                    // Buat atau update image preview
                    if (!previewImg) {
                        const img = document.createElement('img');
                        img.id = 'previewImg';
                        img.className = 'w-full h-full object-cover';
                        img.alt = 'Preview';
                        preview.appendChild(img);
                    }
                    
                    const imgElement = document.getElementById('previewImg');
                    imgElement.src = e.target.result;
                    imgElement.style.display = 'block';
                    
                    // Update preview container
                    preview.className = 'w-24 h-24 rounded-full overflow-hidden border-2 border-[#00c652] bg-gray-50 flex items-center justify-center';
                };
                reader.readAsDataURL(file);
            } else {
                resetPhotoPreview();
            }
        }

        // Clear foto preview
        function clearPhotoPreview() {
            const input = document.getElementById('doctorPhotoInput');
            const preview = document.getElementById('photoPreview');
            const previewImg = document.getElementById('previewImg');
            const placeholder = document.getElementById('previewPlaceholder');
            
            // Clear input
            input.value = '';
            
            // Reset preview
            if (previewImg) {
                previewImg.style.display = 'none';
            }
            
            if (placeholder) {
                placeholder.style.display = 'flex';
            } else {
                // Buat placeholder baru jika tidak ada
                const newPlaceholder = document.createElement('div');
                newPlaceholder.id = 'previewPlaceholder';
                newPlaceholder.className = 'w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center';
                newPlaceholder.innerHTML = '<i data-lucide="camera" class="w-8 h-8 text-gray-400"></i>';
                preview.appendChild(newPlaceholder);
            }
            
            // Reset border
            preview.className = 'w-24 h-24 rounded-full overflow-hidden border-2 border-gray-200 bg-gray-50 flex items-center justify-center';
            
            // Refresh icons
            lucide.createIcons();
        }

        // Reset preview untuk form tambah baru
        function resetPhotoPreview() {
            const preview = document.getElementById('photoPreview');
            const previewImg = document.getElementById('previewImg');
            const placeholder = document.getElementById('previewPlaceholder');
            
            if (previewImg) {
                previewImg.remove();
            }
            
            if (!placeholder) {
                const newPlaceholder = document.createElement('div');
                newPlaceholder.id = 'previewPlaceholder';
                newPlaceholder.className = 'w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center';
                newPlaceholder.innerHTML = '<i data-lucide="camera" class="w-8 h-8 text-gray-400"></i>';
                preview.appendChild(newPlaceholder);
            } else {
                placeholder.style.display = 'flex';
            }
            
            preview.className = 'w-24 h-24 rounded-full overflow-hidden border-2 border-gray-200 bg-gray-50 flex items-center justify-center';
            lucide.createIcons();
        }

        // Auto preview saat form load (untuk edit mode)
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });

        // Confirm Delete Doctor
        function confirmDeleteDoctor(doctorId) {
            showConfirmModal(
                'Hapus Dokter Permanen?',
                'Apakah Anda yakin ingin menghapus dokter ini? Data dokter dan semua riwayat pendidikannya akan dihapus secara permanen dan tidak dapat dikembalikan.',
                () => {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.innerHTML = `
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="${doctorId}">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            );
        }

        // Custom Confirm Modal
        function showConfirmModal(title, message, onConfirm) {
            const modal = document.createElement('div');
            modal.id = 'customConfirmModal';
            modal.className = 'fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8" onclick="event.stopPropagation()">
                    <div class="text-center mb-6">
                        <i data-lucide="alert-triangle" class="w-16 h-16 text-red-600 mx-auto mb-4"></i>
                        <h2 class="text-2xl text-black mb-2">${title}</h2>
                        <p class="text-gray-600">${message}</p>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="closeConfirmModal()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button onclick="confirmAction()" class="flex-1 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors cursor-pointer">
                            Ya, Hapus
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            lucide.createIcons();
            
            window.confirmAction = () => {
                closeConfirmModal();
                onConfirm();
            };
            
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeConfirmModal();
            });
        }

        function closeConfirmModal() {
            const modal = document.getElementById('customConfirmModal');
            if (modal) modal.remove();
        }
    </script>
</body>
</html>
