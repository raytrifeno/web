<?php
session_start();
require_once 'config/db.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header('Location: auth/login.php');
    exit();
}

$pageTitle = "Profil Saya";
include 'includes/header.php';

// Get user data from database
$userId = $_SESSION['user_id'];

// Get user info dengan mysqli
$userQuery = "SELECT * FROM users WHERE id = '" . bersihkanInput($userId) . "' AND is_active = 1";
$userResult = ambilData($userQuery);

if (empty($userResult)) {
    // User not found, logout
    session_destroy();
    header('Location: login.php');
    exit();
}

$user = $userResult[0]; // Ambil data user pertama

// Update session dengan data terbaru
$_SESSION['user_name'] = $user['name'];
$_SESSION['user_image'] = $user['profile_image'];

// Get appointments with doctor info (terbaru di atas)
$appointmentsQuery = "SELECT 
                        a.id,
                        a.appointment_date,
                        a.time_slot,
                        a.status,
                        a.created_at,
                        d.name as doctor,
                        s.name as specialty,
                        d.location
                    FROM appointments a
                    JOIN doctors d ON a.doctor_id = d.id
                    JOIN specializations s ON d.specialization_id = s.id
                    WHERE a.user_id = '" . bersihkanInput($userId) . "'
                    ORDER BY a.created_at DESC, a.appointment_date DESC, a.time_slot DESC
                    LIMIT 10";
$appointmentsData = ambilData($appointmentsQuery);
$appointments = [];

foreach ($appointmentsData as $row) {
    // Format time for display
    $timeSlot = date('H:i', strtotime($row['time_slot']));
    $endTime = date('H:i', strtotime($row['time_slot'] . ' +1 hour'));
    
    // Determine status based on date
    $appointmentDate = strtotime($row['appointment_date']);
    $today = strtotime(date('Y-m-d'));
    
    if ($row['status'] === 'cancelled') {
        $status = 'cancelled';
    } elseif ($row['status'] === 'completed' || $appointmentDate < $today) {
        $status = 'completed';
    } else {
        $status = 'upcoming';
    }
    
    $appointments[] = [
        'id' => $row['id'],
        'doctor' => $row['doctor'],
        'specialty' => $row['specialty'],
        'date' => $row['appointment_date'],
        'time' => $timeSlot . ' - ' . $endTime,
        'location' => $row['location'],
        'status' => $status
    ];
}

// Count total visits (completed appointments)
$visitsQuery = "SELECT COUNT(*) as total FROM appointments WHERE user_id = '" . bersihkanInput($userId) . "' AND status = 'completed'";
$visitsResult = ambilData($visitsQuery);
$totalVisits = $visitsResult[0]['total'];

// Count pending appointments (not cancelled, not completed)
$pendingQuery = "SELECT COUNT(*) as total FROM appointments WHERE user_id = '" . bersihkanInput($userId) . "' AND status IN ('pending', 'confirmed')";
$pendingResult = ambilData($pendingQuery);
$pendingAppointments = $pendingResult[0]['total'];
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#00c652] to-[#00b349] text-white py-16 mt-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col md:flex-row items-center gap-6 fade-in-up">
            <!-- Profile Picture -->
            <div class="relative">
                <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-xl">
                    <img id="profileImage" src="<?= !empty($user['profile_image']) && $user['profile_image'] !== 'default-avatar.png' ? 'uploads/users/' . $user['profile_image'] : 'https://ui-avatars.com/api/?name=' . urlencode($user['name']) . '&size=128&background=00c652&color=fff' ?>" 
                         alt="Profile" class="w-full h-full object-cover">
                </div>
                <input type="file" id="photoInput" accept="image/jpeg,image/png,image/jpg" class="hidden" onchange="uploadPhoto(this)">
                <button onclick="document.getElementById('photoInput').click()" class="absolute bottom-0 right-0 bg-white text-[#00c652] p-2 rounded-full shadow-lg hover:bg-gray-100 transition-colors cursor-pointer">
                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- User Info -->
            <div class="flex-1 text-center md:text-left">
                <h1 class="text-3xl lg:text-4xl mb-2"><?= htmlspecialchars($user['name']) ?></h1>
                <p class="text-white/90 mb-4"><?= htmlspecialchars($user['email']) ?></p>
                <div class="flex flex-wrap gap-4 justify-center md:justify-start">
                    <div class="flex items-center gap-2">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        <span><?= htmlspecialchars($user['phone'] ?? 'Belum diisi') ?></span>
                    </div>
                    <?php if (!empty($user['blood_type'])): ?>
                    <div class="flex items-center gap-2">
                        <i data-lucide="activity" class="w-4 h-4"></i>
                        <span>Golongan Darah: <?= htmlspecialchars($user['blood_type']) ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center">
                    <p class="text-3xl mb-1"><?= $pendingAppointments ?></p>
                    <p class="text-sm text-white/80">Janji Temu</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 text-center">
                    <p class="text-3xl mb-1"><?= $totalVisits ?></p>
                    <p class="text-sm text-white/80">Kunjungan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="container mx-auto px-4 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-4 space-y-2 fade-in-left">
                <button onclick="switchTab('overview')" class="tab-button w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all bg-[#00c652] text-white cursor-pointer">
                    <i data-lucide="user" class="w-5 h-5"></i>
                    <span>Ringkasan</span>
                </button>
                <button onclick="switchTab('appointments')" class="tab-button w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-gray-100 text-gray-700 cursor-pointer">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    <span>Janji Temu</span>
                </button>
                <button onclick="switchTab('settings')" class="tab-button w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-gray-100 text-gray-700 cursor-pointer">
                    <i data-lucide="settings" class="w-5 h-5"></i>
                    <span>Pengaturan</span>
                </button>
                <a href="auth/logout.php" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all hover:bg-red-50 text-red-600 cursor-pointer">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="lg:col-span-3">
            <!-- Overview Tab -->
            <div id="overview" class="tab-content fade-in-right">
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl text-black">Informasi Pribadi</h2>
                        <button id="editBtn" onclick="toggleEdit()" class="flex items-center gap-2 text-[#00c652] hover:text-[#00b349] cursor-pointer">
                            <i data-lucide="edit-2" class="w-5 h-5"></i>
                            <span id="editBtnText">Edit</span>
                        </button>
                    </div>

                    <form id="profileForm" onsubmit="updateProfile(event)">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Nama Lengkap</label>
                            <p class="profile-display text-gray-900 text-lg"><?= htmlspecialchars($user['name']) ?></p>
                            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="profile-edit hidden w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Email</label>
                            <p class="text-gray-900 text-lg"><?= htmlspecialchars($user['email']) ?></p>
                            <p class="profile-display text-gray-500 text-sm mt-1">Email tidak dapat diubah</p>
                            <p class="profile-edit hidden text-gray-500 text-sm mt-1">Email tidak dapat diubah</p>
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Nomor Telepon</label>
                            <p class="profile-display text-gray-900 text-lg"><?= htmlspecialchars($user['phone'] ?? 'Belum diisi') ?></p>
                            <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" class="profile-edit hidden w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Tanggal Lahir</label>
                            <p class="profile-display text-gray-900 text-lg"><?= !empty($user['birth_date']) ? date('d F Y', strtotime($user['birth_date'])) : 'Belum diisi' ?></p>
                            <input type="date" name="birth_date" value="<?= htmlspecialchars($user['birth_date'] ?? '') ?>" class="profile-edit hidden w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-gray-600 text-sm mb-2">Alamat</label>
                            <p class="profile-display text-gray-900 text-lg"><?= htmlspecialchars($user['address'] ?? 'Belum diisi') ?></p>
                            <textarea name="address" class="profile-edit hidden w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none" rows="2"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Golongan Darah</label>
                            <p class="profile-display text-gray-900 text-lg"><?= htmlspecialchars($user['blood_type'] ?? 'Belum diisi') ?></p>
                            <select name="blood_type" class="profile-edit hidden w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                                <option value="">Pilih</option>
                                <option value="A+" <?= ($user['blood_type'] ?? '') === 'A+' ? 'selected' : '' ?>>A+</option>
                                <option value="A-" <?= ($user['blood_type'] ?? '') === 'A-' ? 'selected' : '' ?>>A-</option>
                                <option value="B+" <?= ($user['blood_type'] ?? '') === 'B+' ? 'selected' : '' ?>>B+</option>
                                <option value="B-" <?= ($user['blood_type'] ?? '') === 'B-' ? 'selected' : '' ?>>B-</option>
                                <option value="AB+" <?= ($user['blood_type'] ?? '') === 'AB+' ? 'selected' : '' ?>>AB+</option>
                                <option value="AB-" <?= ($user['blood_type'] ?? '') === 'AB-' ? 'selected' : '' ?>>AB-</option>
                                <option value="O+" <?= ($user['blood_type'] ?? '') === 'O+' ? 'selected' : '' ?>>O+</option>
                                <option value="O-" <?= ($user['blood_type'] ?? '') === 'O-' ? 'selected' : '' ?>>O-</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Alergi</label>
                            <p class="profile-display text-gray-900 text-lg"><?= htmlspecialchars($user['allergies'] ?? 'Tidak ada') ?></p>
                            <input type="text" name="allergies" value="<?= htmlspecialchars($user['allergies'] ?? '') ?>" placeholder="Tidak ada" class="profile-edit hidden w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-600 text-sm mb-2">Kontak Darurat</label>
                            <p class="profile-display text-gray-900 text-lg"><?= htmlspecialchars($user['emergency_contact'] ?? 'Belum diisi') ?></p>
                            <input type="tel" name="emergency_contact" value="<?= htmlspecialchars($user['emergency_contact'] ?? '') ?>" class="profile-edit hidden w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                        </div>
                    </div>

                    <!-- Edit Actions -->
                    <div id="editActions" class="hidden mt-6 flex items-center gap-4">
                        <button type="submit" class="px-6 py-3 bg-[#00c652] text-white rounded-lg hover:bg-[#00b349] transition-all cursor-pointer">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="cancelEdit()" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:border-gray-400 hover:bg-gray-50 transition-all cursor-pointer">
                            Batal
                        </button>
                    </div>
                    </form>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="public/doctors.php" class="bg-gradient-to-br from-[#00c652] to-[#00b349] text-white p-6 rounded-2xl hover:shadow-xl transition-all card-hover cursor-pointer">
                        <i data-lucide="calendar-plus" class="w-12 h-12 mb-4"></i>
                        <h3 class="text-xl mb-2">Buat Janji Temu</h3>
                        <p class="text-white/80">Jadwalkan konsultasi dengan dokter</p>
                    </a>
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-2xl hover:shadow-xl transition-all card-hover cursor-pointer">
                        <i data-lucide="pill" class="w-12 h-12 mb-4"></i>
                        <h3 class="text-xl mb-2">Resep Online</h3>
                        <p class="text-white/80">Lihat dan pesan resep Anda</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-2xl hover:shadow-xl transition-all card-hover cursor-pointer">
                        <i data-lucide="file-text" class="w-12 h-12 mb-4"></i>
                        <h3 class="text-xl mb-2">Hasil Lab</h3>
                        <p class="text-white/80">Akses hasil pemeriksaan lab</p>
                    </div>
                </div>
            </div>

            <!-- Appointments Tab -->
            <div id="appointments" class="tab-content hidden fade-in-right">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <h2 class="text-2xl text-black">Janji Temu Saya</h2>
                        
                        <!-- Filter Buttons -->
                        <div class="flex gap-2 overflow-x-auto pb-2">
                            <button onclick="filterAppointments('all')" class="filter-btn px-4 py-2 rounded-lg whitespace-nowrap transition-colors bg-[#00c652] text-white cursor-pointer">
                                Semua
                            </button>
                            <button onclick="filterAppointments('upcoming')" class="filter-btn px-4 py-2 rounded-lg whitespace-nowrap transition-colors border-2 border-gray-200 text-gray-700 hover:border-[#00c652] cursor-pointer">
                                Akan Datang
                            </button>
                            <button onclick="filterAppointments('completed')" class="filter-btn px-4 py-2 rounded-lg whitespace-nowrap transition-colors border-2 border-gray-200 text-gray-700 hover:border-[#00c652] cursor-pointer">
                                Selesai
                            </button>
                            <button onclick="filterAppointments('cancelled')" class="filter-btn px-4 py-2 rounded-lg whitespace-nowrap transition-colors border-2 border-gray-200 text-gray-700 hover:border-[#00c652] cursor-pointer">
                                Dibatalkan
                            </button>
                        </div>
                    </div>

                    <?php if (empty($appointments)): ?>
                        <div class="text-center py-12">
                            <i data-lucide="calendar-x" class="w-16 h-16 text-gray-300 mx-auto mb-4"></i>
                            <p class="text-gray-600 text-lg mb-2">Anda belum pernah membuat janji</p>
                            <p class="text-gray-500 mb-6">Buat janji temu dengan dokter untuk memulai konsultasi</p>
                            <a href="public/doctors.php" class="inline-flex items-center gap-2 bg-[#00c652] text-white px-6 py-3 rounded-lg hover:bg-[#00b349] transition-colors cursor-pointer">
                                <i data-lucide="calendar-plus" class="w-5 h-5"></i>
                                <span>Buat Janji Sekarang</span>
                            </a>
                        </div>
                    <?php else: ?>
                    <div id="appointmentsList" class="space-y-4">
                        <?php foreach ($appointments as $apt): ?>
                            <div class="appointment-card border-2 border-gray-200 rounded-xl p-4 hover:border-[#00c652] transition-colors" data-status="<?= $apt['status'] ?>" data-id="<?= $apt['id'] ?>">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-3">
                                    <div>
                                        <h3 class="text-lg text-black mb-1"><?= $apt['doctor'] ?></h3>
                                        <p class="text-[#00c652]"><?= $apt['specialty'] ?></p>
                                    </div>
                                    <span class="<?= $apt['status'] === 'upcoming' ? 'badge-info' : ($apt['status'] === 'cancelled' ? 'badge-error' : 'badge-success') ?> w-fit">
                                        <?= $apt['status'] === 'upcoming' ? 'Akan Datang' : ($apt['status'] === 'cancelled' ? 'Dibatalkan' : 'Selesai') ?>
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-sm text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                        <span><?= date('d M Y', strtotime($apt['date'])) ?></span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="clock" class="w-4 h-4"></i>
                                        <span><?= $apt['time'] ?></span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                                        <span><?= $apt['location'] ?></span>
                                    </div>
                                </div>

                                <?php if ($apt['status'] === 'upcoming'): ?>
                                    <div class="mt-4 pt-4 border-t border-gray-200 flex gap-2">
                                        <button onclick="confirmCancelAppointment(<?= $apt['id'] ?>)" class="px-4 py-2 border-2 border-red-500 text-red-500 rounded-lg hover:bg-red-50 transition-colors cursor-pointer text-sm sm:text-base">
                                            Batalkan
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Empty State for Filtered Results -->
                    <div id="emptyFilterState" class="hidden text-center py-12">
                        <i data-lucide="calendar-x" class="w-16 h-16 text-gray-300 mx-auto mb-4"></i>
                        <p class="text-gray-600 text-lg mb-2">Tidak ada janji temu</p>
                        <p class="text-gray-500">Belum ada janji temu dengan status ini</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Settings Tab -->
            <div id="settings" class="tab-content hidden fade-in-right">
                <!-- Change Password -->
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h2 class="text-2xl text-black mb-6">Ubah Password</h2>
                    
                    <form id="passwordForm" onsubmit="changePassword(event)" class="space-y-4">
                        <div>
                            <label class="block text-gray-700 mb-2">Password Lama</label>
                            <div class="relative">
                                <input type="password" id="currentPassword" name="current_password" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none"
                                       placeholder="Masukkan password lama">
                                <button type="button" onclick="togglePasswordVisibility('currentPassword')" 
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Password Baru</label>
                            <div class="relative">
                                <input type="password" id="newPassword" name="new_password" required minlength="6"
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none"
                                       placeholder="Minimal 6 karakter">
                                <button type="button" onclick="togglePasswordVisibility('newPassword')" 
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <p class="text-gray-500 text-sm mt-1">Minimal 6 karakter</p>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Konfirmasi Password Baru</label>
                            <div class="relative">
                                <input type="password" id="confirmPassword" name="confirm_password" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none"
                                       placeholder="Ketik ulang password baru">
                                <button type="button" onclick="togglePasswordVisibility('confirmPassword')" 
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-[#00c652] text-white py-3 rounded-lg hover:bg-[#00b349] transition-colors cursor-pointer">
                            Ubah Password
                        </button>
                    </form>
                </div>

                <!-- Delete Account -->
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl text-black mb-6">Hapus Akun</h2>
                    
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <div class="flex gap-3">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-red-800 font-medium mb-1">Peringatan!</p>
                                <p class="text-red-700 text-sm">Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus secara permanen.</p>
                            </div>
                        </div>
                    </div>
                    
                    <button onclick="confirmDeleteAccount()" class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition-colors cursor-pointer">
                        Hapus Akun Saya
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cancel Appointment Confirmation Modal -->
<div id="cancelModal" class="modal-backdrop fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8" onclick="event.stopPropagation()">
        <div class="text-center mb-6">
            <i data-lucide="calendar-x" class="w-16 h-16 text-orange-600 mx-auto mb-4"></i>
            <h2 class="text-2xl text-black mb-2">Batalkan Janji Temu?</h2>
            <p class="text-gray-600">Apakah Anda yakin ingin membatalkan janji temu ini?</p>
        </div>
        
        <div class="flex gap-3">
            <button type="button" onclick="closeCancelModal()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                Tidak
            </button>
            <button type="button" onclick="cancelAppointment()" class="flex-1 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors cursor-pointer">
                Ya, Batalkan
            </button>
        </div>
    </div>
</div>

<!-- Delete Account Confirmation Modal -->
<div id="deleteModal" class="modal-backdrop fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8" onclick="event.stopPropagation()">
        <div class="text-center mb-6">
            <i data-lucide="alert-triangle" class="w-16 h-16 text-red-600 mx-auto mb-4"></i>
            <h2 class="text-2xl text-black mb-2">Konfirmasi Hapus Akun</h2>
            <p class="text-gray-600">Masukkan password Anda untuk mengonfirmasi penghapusan akun</p>
        </div>
        
        <form id="deleteForm" onsubmit="deleteAccount(event)">
            <div class="mb-6">
                <input type="password" id="deletePassword" required placeholder="Masukkan password"
                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-red-500 focus:outline-none">
            </div>
            
            <div class="flex gap-3">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors cursor-pointer">
                    Hapus Akun
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Global variable to store appointment ID for cancellation
let appointmentToCancel = null;

// Tab Management with URL Hash Persistence
function switchTab(tabName) {
    console.log('switchTab called for:', tabName);
    
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });
    
    // Show selected tab
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.classList.remove('hidden');
    } else {
        console.error('Tab not found:', tabName);
        return;
    }
    
    // Update all buttons - remove active state
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('bg-[#00c652]', 'text-white');
        btn.classList.add('text-gray-700');
    });
    
    // Find and activate the correct button
    const buttons = document.querySelectorAll('.tab-button');
    buttons.forEach(btn => {
        const onclickAttr = btn.getAttribute('onclick');
        if (onclickAttr && onclickAttr.includes(`'${tabName}'`)) {
            btn.classList.add('bg-[#00c652]', 'text-white');
            btn.classList.remove('text-gray-700');
            console.log('Button activated for:', tabName);
        }
    });
    
    // Update URL hash and save to sessionStorage
    if (window.location.hash !== '#' + tabName) {
        window.location.hash = tabName;
    }
    sessionStorage.setItem('currentTab', tabName);
    
    // Refresh icons
    lucide.createIcons();
}

// Load tab from URL hash on page load
window.addEventListener('DOMContentLoaded', function() {
    let hash = window.location.hash.substring(1);
    const validTabs = ['overview', 'appointments', 'settings'];
    
    console.log('Page loaded. URL hash:', hash);
    
    // If no hash, try sessionStorage
    if (!hash || !validTabs.includes(hash)) {
        const savedTab = sessionStorage.getItem('currentTab');
        console.log('SessionStorage tab:', savedTab);
        if (savedTab && validTabs.includes(savedTab)) {
            hash = savedTab;
            window.location.hash = hash;
        }
    }
    
    // Switch to tab if we have a valid one
    if (hash && validTabs.includes(hash)) {
        console.log('Switching to tab:', hash);
        switchTab(hash);
    } else {
        console.log('Using default tab: overview');
        // Make sure overview button is active by default
        switchTab('overview');
    }
});

// Handle hash changes (browser back/forward)
window.addEventListener('hashchange', function() {
    const hash = window.location.hash.substring(1);
    const validTabs = ['overview', 'appointments', 'settings'];
    console.log('Hash changed to:', hash);
    if (hash && validTabs.includes(hash)) {
        switchTab(hash);
    }
});

// Toggle edit mode
let isEditing = false;

function toggleEdit() {
    isEditing = !isEditing;
    const displays = document.querySelectorAll('.profile-display');
    const inputs = document.querySelectorAll('.profile-edit');
    const editActions = document.getElementById('editActions');
    const editBtn = document.getElementById('editBtnText');
    
    if (isEditing) {
        // Entering edit mode - show inputs, hide displays
        displays.forEach(el => el.classList.add('hidden'));
        inputs.forEach(el => el.classList.remove('hidden'));
        editActions.classList.remove('hidden');
        editBtn.textContent = 'Batal';
    } else {
        // Exiting edit mode - show displays, hide inputs
        displays.forEach(el => el.classList.remove('hidden'));
        inputs.forEach(el => el.classList.add('hidden'));
        editActions.classList.add('hidden');
        editBtn.textContent = 'Edit';
    }
    
    lucide.createIcons();
}

function cancelEdit() {
    // Reload page dengan mempertahankan hash
    const currentHash = window.location.hash || '#overview';
    window.location.href = window.location.pathname + currentHash;
}

// Update profile info
function updateProfile(e) {
    e.preventDefault();
    showLoading();
    
    const formData = new FormData(e.target);
    formData.append('action', 'update_info');
    
    fetch('ajax/update-profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showToast(data.message, 'success');
            // Reload dengan mempertahankan hash
            const currentHash = window.location.hash || '#overview';
            setTimeout(() => {
                window.location.href = window.location.pathname + '?_=' + Date.now() + currentHash;
            }, 1000);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showToast('Terjadi kesalahan', 'error');
    });
}

// Upload photo
function uploadPhoto(input) {
    if (!input.files || !input.files[0]) return;
    
    const file = input.files[0];
    const maxSize = 2 * 1024 * 1024; // 2MB
    
    if (file.size > maxSize) {
        showToast('Ukuran file maksimal 2MB', 'error');
        return;
    }
    
    if (!file.type.match('image/(jpeg|jpg|png)')) {
        showToast('Tipe file harus JPG atau PNG', 'error');
        return;
    }
    
    showLoading();
    
    const formData = new FormData();
    formData.append('action', 'upload_photo');
    formData.append('photo', file);
    
    fetch('ajax/update-profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Upload response:', data);
        hideLoading();
        if (data.success) {
            showToast(data.message, 'success');
            console.log('Image uploaded, reloading page...');
            // Force reload dari server, bukan cache
            setTimeout(() => {
                const currentHash = window.location.hash || '#overview';
                window.location.href = window.location.pathname + '?_=' + Date.now() + currentHash;
            }, 1000);
        } else {
            showToast(data.message, 'error');
            console.error('Upload failed:', data.message);
        }
    })
    .catch(error => {
        hideLoading();
        showToast('Terjadi kesalahan', 'error');
        console.error('Upload error:', error);
    });
}

// Change password
function changePassword(e) {
    e.preventDefault();
    
    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    // Client-side validation
    if (!currentPassword || !newPassword || !confirmPassword) {
        showToast('Semua field harus diisi', 'error');
        return;
    }
    
    if (newPassword !== confirmPassword) {
        showToast('Password baru tidak cocok', 'error');
        return;
    }
    
    if (newPassword.length < 6) {
        showToast('Password minimal 6 karakter', 'error');
        return;
    }
    
    if (currentPassword === newPassword) {
        showToast('Password baru harus berbeda dengan password lama', 'error');
        return;
    }
    
    showLoading();
    
    const formData = new FormData();
    formData.append('action', 'change_password');
    formData.append('current_password', currentPassword);
    formData.append('new_password', newPassword);
    formData.append('confirm_password', confirmPassword);
    
    fetch('ajax/update-profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showToast(data.message, 'success');
            document.getElementById('passwordForm').reset();
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showToast('Terjadi kesalahan', 'error');
        console.error('Error:', error);
    });
}

// Delete account
function confirmDeleteAccount() {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
    lucide.createIcons();
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
    document.getElementById('deleteForm').reset();
}

function deleteAccount(e) {
    e.preventDefault();
    
    const password = document.getElementById('deletePassword').value;
    
    showLoading();
    
    const formData = new FormData();
    formData.append('action', 'delete_account');
    formData.append('password', password);
    
    fetch('ajax/update-profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showToast(data.message, 'success');
            setTimeout(() => {
                window.location.href = 'logout.php';
            }, 1500);
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showToast('Terjadi kesalahan', 'error');
    });
}

function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
}

// Cancel appointment
function confirmCancelAppointment(id) {
    appointmentToCancel = id;
    document.getElementById('cancelModal').classList.remove('hidden');
    document.getElementById('cancelModal').classList.add('flex');
    lucide.createIcons();
}

function closeCancelModal() {
    appointmentToCancel = null;
    document.getElementById('cancelModal').classList.add('hidden');
    document.getElementById('cancelModal').classList.remove('flex');
}

function cancelAppointment() {
    if (!appointmentToCancel) return;
    
    const appointmentId = appointmentToCancel;
    closeCancelModal();
    showLoading();
    
    const formData = new FormData();
    formData.append('appointment_id', appointmentId);
    
    fetch('ajax/cancel-appointment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showToast(data.message, 'success');
            
            // Update card tanpa reload - ubah status dan pindahkan ke akhir
            const card = document.querySelector(`.appointment-card[data-id="${appointmentId}"]`);
            if (card) {
                // Update status
                card.setAttribute('data-status', 'cancelled');
                
                // Update badge
                const badge = card.querySelector('span[class*="badge"]');
                if (badge) {
                    badge.className = 'badge-error w-fit';
                    badge.textContent = 'Dibatalkan';
                }
                
                // Remove cancel button
                const actionDiv = card.querySelector('.border-t');
                if (actionDiv) {
                    actionDiv.remove();
                }
                
                // Move card to end of list
                const appointmentsList = document.getElementById('appointmentsList');
                appointmentsList.appendChild(card);
                
                // If currently filtered to upcoming, hide the card
                const activeFilter = document.querySelector('.filter-btn.bg-\\[\\#00c652\\]');
                if (activeFilter && activeFilter.textContent.trim() === 'Akan Datang') {
                    card.style.display = 'none';
                    checkEmptyState();
                }
            }
            
            lucide.createIcons();
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showToast('Terjadi kesalahan', 'error');
        console.error('Error:', error);
    });
}

// Filter appointments
function filterAppointments(status) {
    const cards = document.querySelectorAll('.appointment-card');
    const emptyState = document.getElementById('emptyFilterState');
    const appointmentsList = document.getElementById('appointmentsList');
    
    // Update active filter button
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-[#00c652]', 'text-white');
        btn.classList.add('border-2', 'border-gray-200', 'text-gray-700');
    });
    event.target.classList.add('bg-[#00c652]', 'text-white');
    event.target.classList.remove('border-2', 'border-gray-200', 'text-gray-700');
    
    // Filter cards
    let visibleCount = 0;
    cards.forEach(card => {
        if (status === 'all' || card.getAttribute('data-status') === status) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show/hide empty state
    if (visibleCount === 0) {
        appointmentsList.style.display = 'none';
        emptyState.classList.remove('hidden');
    } else {
        appointmentsList.style.display = 'block';
        emptyState.classList.add('hidden');
    }
    
    lucide.createIcons();
}

function checkEmptyState() {
    const cards = document.querySelectorAll('.appointment-card');
    const emptyState = document.getElementById('emptyFilterState');
    const appointmentsList = document.getElementById('appointmentsList');
    
    let visibleCount = 0;
    cards.forEach(card => {
        if (card.style.display !== 'none') {
            visibleCount++;
        }
    });
    
    if (visibleCount === 0) {
        appointmentsList.style.display = 'none';
        emptyState.classList.remove('hidden');
    } else {
        appointmentsList.style.display = 'block';
        emptyState.classList.add('hidden');
    }
    
    lucide.createIcons();
}

// Close modal on backdrop click
document.getElementById('cancelModal')?.addEventListener('click', closeCancelModal);
document.getElementById('deleteModal')?.addEventListener('click', closeDeleteModal);
</script>

<?php include 'includes/footer.php'; ?>
