<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit();
}

// Get doctor_id from URL
if (!isset($_GET['doctor_id'])) {
    header('Location: doctors.php');
    exit();
}

$doctorId = bersihkanInput($_GET['doctor_id']);

// Ambil data dokter
$doctorData = ambilData("SELECT * FROM doctors WHERE id = '$doctorId'");
if (count($doctorData) == 0) {
    header('Location: doctors.php');
    exit();
}
$doctor = $doctorData[0];
$pageTitle = "Kelola Pendidikan - " . $doctor['name'];

$message = '';
$error = '';
$editEducation = null;

// Proses form submission
if ($_POST) {
    $action = $_POST['action'];
    
    if ($action == 'create') {
        $institution = $_POST['institution'];
        $degree = $_POST['degree'] ?? '';
        $yearStart = $_POST['year_start'];
        $yearEnd = $_POST['year_end'] ?? null;
        $description = $_POST['description'] ?? '';
        $displayOrder = $_POST['display_order'] ?? 0;
        
        if (!empty($institution) && !empty($yearStart)) {
            $institution = bersihkanInput($institution);
            $degree = bersihkanInput($degree);
            $yearStart = bersihkanInput($yearStart);
            $yearEnd = !empty($yearEnd) ? bersihkanInput($yearEnd) : 'NULL';
            $description = bersihkanInput($description);
            $displayOrder = bersihkanInput($displayOrder);
            
            $yearEndValue = ($yearEnd === 'NULL') ? 'NULL' : "'$yearEnd'";
            
            $query = "INSERT INTO doctor_education (doctor_id, institution, degree, year_start, year_end, description, display_order) 
                      VALUES ('$doctorId', '$institution', '$degree', '$yearStart', $yearEndValue, '$description', '$displayOrder')";
            $berhasil = jalankanQuery($query);
            
            if ($berhasil) {
                $message = 'Pendidikan berhasil ditambahkan';
            } else {
                $error = 'Gagal menambahkan pendidikan';
            }
        } else {
            $error = 'Institusi dan tahun mulai harus diisi';
        }
    }
    
    elseif ($action == 'update') {
        $id = $_POST['id'];
        $institution = $_POST['institution'];
        $degree = $_POST['degree'] ?? '';
        $yearStart = $_POST['year_start'];
        $yearEnd = $_POST['year_end'] ?? null;
        $description = $_POST['description'] ?? '';
        $displayOrder = $_POST['display_order'] ?? 0;
        
        if (!empty($institution) && !empty($yearStart)) {
            $id = bersihkanInput($id);
            $institution = bersihkanInput($institution);
            $degree = bersihkanInput($degree);
            $yearStart = bersihkanInput($yearStart);
            $yearEnd = !empty($yearEnd) ? bersihkanInput($yearEnd) : 'NULL';
            $description = bersihkanInput($description);
            $displayOrder = bersihkanInput($displayOrder);
            
            $yearEndValue = ($yearEnd === 'NULL') ? 'NULL' : "'$yearEnd'";
            
            $query = "UPDATE doctor_education SET 
                      institution = '$institution',
                      degree = '$degree',
                      year_start = '$yearStart',
                      year_end = $yearEndValue,
                      description = '$description',
                      display_order = '$displayOrder'
                      WHERE id = '$id' AND doctor_id = '$doctorId'";
            $berhasil = jalankanQuery($query);
            
            if ($berhasil) {
                $message = 'Pendidikan berhasil diupdate';
            } else {
                $error = 'Gagal mengupdate pendidikan';
            }
        } else {
            $error = 'Institusi dan tahun mulai harus diisi';
        }
    }
    
    elseif ($action == 'delete') {
        $id = $_POST['id'];
        $id = bersihkanInput($id);
        
        $query = "DELETE FROM doctor_education WHERE id = '$id' AND doctor_id = '$doctorId'";
        $berhasil = jalankanQuery($query);
        
        if ($berhasil) {
            $message = 'Pendidikan berhasil dihapus';
        } else {
            $error = 'Gagal menghapus pendidikan';
        }
    }
}

// Check for edit mode
if (isset($_GET['edit'])) {
    $editId = bersihkanInput($_GET['edit']);
    $editData = ambilData("SELECT * FROM doctor_education WHERE id = '$editId' AND doctor_id = '$doctorId'");
    if (count($editData) > 0) {
        $editEducation = $editData[0];
    }
}

// Ambil semua data pendidikan
$educations = ambilData("SELECT * FROM doctor_education WHERE doctor_id = '$doctorId' ORDER BY display_order ASC, year_start DESC");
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
</head>
<body class="bg-gray-100">
    <?php include 'includes/sidebar.php'; ?>

    <div class="ml-0 lg:ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="px-4 sm:px-6 lg:px-8 py-4 lg:py-6">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <a href="doctors.php?edit=<?= $doctorId ?>" class="text-gray-600 hover:text-gray-900 cursor-pointer">
                            <i data-lucide="arrow-left" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                        </a>
                        <div class="flex-1">
                            <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">Kelola Pendidikan</h1>
                            <p class="text-gray-600 mt-1 text-sm lg:text-base">Riwayat pendidikan: <?= htmlspecialchars($doctor['name']) ?></p>
                        </div>
                    </div>
                    <button onclick="toggleAddForm()" class="bg-[#00c652] text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg hover:bg-[#00b349] transition-colors cursor-pointer w-full sm:w-auto">
                        <i data-lucide="plus" class="w-5 h-5 inline mr-2"></i><span class="text-sm sm:text-base">Tambah Pendidikan</span>
                    </button>
                </div>
            </div>
        </header>

        <main class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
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

            <!-- Add/Edit Form -->
            <div id="educationForm" class="bg-white rounded-2xl shadow-lg p-8 mb-6" style="display: <?= ($_POST || $editEducation) ? 'block' : 'none' ?>;">
                <h2 class="text-2xl font-bold text-gray-900 mb-6"><?= $editEducation ? 'Edit Pendidikan' : 'Tambah Pendidikan Baru' ?></h2>
                
                <form method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="<?= $editEducation ? 'update' : 'create' ?>">
                    <?php if ($editEducation): ?>
                        <input type="hidden" name="id" value="<?= $editEducation['id'] ?>">
                    <?php endif; ?>
                    
                    <div>
                        <label class="block text-gray-700 mb-2">Institusi Pendidikan *</label>
                        <input type="text" name="institution" required value="<?= $editEducation ? htmlspecialchars($editEducation['institution']) : '' ?>" placeholder="Contoh: Universitas Indonesia" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2">Gelar/Jenjang</label>
                        <input type="text" name="degree" value="<?= $editEducation ? htmlspecialchars($editEducation['degree']) : '' ?>" placeholder="Contoh: Dokter Umum, Spesialis Kardiologi" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 mb-2">Tahun Mulai *</label>
                            <input type="number" name="year_start" required min="1950" max="2100" value="<?= $editEducation ? $editEducation['year_start'] : '' ?>" placeholder="2015" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-700 mb-2">Tahun Selesai</label>
                            <input type="number" name="year_end" min="1950" max="2100" value="<?= $editEducation ? $editEducation['year_end'] : '' ?>" placeholder="2020 (Kosongkan jika masih berlangsung)" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                            <small class="text-gray-500">Kosongkan jika masih berlangsung</small>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="3" placeholder="Prestasi, fokus studi, atau informasi tambahan..." class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none resize-vertical"><?= $editEducation ? htmlspecialchars($editEducation['description']) : '' ?></textarea>
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2">Urutan Tampilan</label>
                        <input type="number" name="display_order" min="0" value="<?= $editEducation ? $editEducation['display_order'] : '0' ?>" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                        <small class="text-gray-500">Semakin kecil angka, semakin atas urutannya</small>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="button" onclick="hideForm()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">Batal</button>
                        <button type="submit" class="flex-1 py-3 bg-[#00c652] text-white rounded-lg hover:bg-[#00b349] cursor-pointer">
                            <?= $editEducation ? 'Update' : 'Simpan' ?>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Education List -->
            <?php if (count($educations) > 0): ?>
                <div class="grid gap-4">
                    <?php foreach ($educations as $edu): ?>
                        <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-start gap-4">
                                        <div class="bg-[#00c652] text-white p-3 rounded-lg">
                                            <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-xl font-bold text-gray-900 mb-1"><?= htmlspecialchars($edu['institution']) ?></h3>
                                            <?php if (!empty($edu['degree'])): ?>
                                                <p class="text-gray-700 font-medium mb-2"><?= htmlspecialchars($edu['degree']) ?></p>
                                            <?php endif; ?>
                                            <p class="text-sm text-gray-500 mb-3">
                                                <i data-lucide="calendar" class="w-4 h-4 inline mr-1"></i>
                                                <?= $edu['year_start'] ?> - <?= $edu['year_end'] ?? 'Sekarang' ?>
                                            </p>
                                            <?php if (!empty($edu['description'])): ?>
                                                <p class="text-gray-600 text-sm"><?= htmlspecialchars($edu['description']) ?></p>
                                            <?php endif; ?>
                                            <p class="text-xs text-gray-400 mt-2">
                                                <i data-lucide="arrow-up-down" class="w-3 h-3 inline mr-1"></i>
                                                Urutan: <?= $edu['display_order'] ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-2 ml-4">
                                    <a href="doctor-education.php?doctor_id=<?= $doctorId ?>&edit=<?= $edu['id'] ?>" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg cursor-pointer transition-colors">
                                        <i data-lucide="pencil" class="w-5 h-5"></i>
                                    </a>
                                    <button type="button" onclick="confirmDelete(<?= $edu['id'] ?>)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg cursor-pointer transition-colors">
                                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <i data-lucide="graduation-cap" class="w-20 h-20 text-gray-300 mx-auto mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Riwayat Pendidikan</h3>
                    <p class="text-gray-600 mb-6">Mulai tambahkan riwayat pendidikan dokter</p>
                    <button onclick="toggleAddForm()" class="bg-[#00c652] text-white px-6 py-3 rounded-lg hover:bg-[#00b349] transition-colors cursor-pointer">
                        <i data-lucide="plus" class="w-5 h-5 inline mr-2"></i>Tambah Pendidikan
                    </button>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        lucide.createIcons();

        function toggleAddForm() {
            const form = document.getElementById('educationForm');
            if (form.style.display === 'none' || form.style.display === '') {
                form.style.display = 'block';
                form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                form.style.display = 'none';
            }
        }

        function hideForm() {
            document.getElementById('educationForm').style.display = 'none';
            window.location.href = 'doctor-education.php?doctor_id=<?= $doctorId ?>';
        }

        function confirmDelete(eduId) {
            showConfirmModal(
                'Hapus Pendidikan?',
                'Apakah Anda yakin ingin menghapus data pendidikan ini?',
                () => {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.innerHTML = `
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="${eduId}">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            );
        }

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
