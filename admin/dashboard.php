<?php
session_start();
require_once '../config/db.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] != true) {
    header('Location: login.php');
    exit();
}

// Hitung statistik untuk dashboard
$totalDoctors = ambilData("SELECT COUNT(*) as jumlah FROM doctors")[0]['jumlah'];
$totalUsers = ambilData("SELECT COUNT(*) as jumlah FROM users WHERE is_active = 1")[0]['jumlah'];
$totalAppointments = ambilData("SELECT COUNT(*) as jumlah FROM appointments")[0]['jumlah'];
$pendingAppointments = ambilData("SELECT COUNT(*) as jumlah FROM appointments WHERE status = 'pending'")[0]['jumlah'];

// Ambil 10 janji temu terbaru
$query_janji_temu = "SELECT a.*, u.name as user_name, d.name as doctor_name, s.name as specialty
                     FROM appointments a
                     JOIN users u ON a.user_id = u.id
                     JOIN doctors d ON a.doctor_id = d.id
                     JOIN specializations s ON d.specialization_id = s.id
                     ORDER BY a.created_at DESC
                     LIMIT 10";
$appointments = ambilData($query_janji_temu);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hospital</title>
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
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Dashboard</h1>
                <p class="text-gray-600 mt-1 text-sm lg:text-base">Selamat datang di Admin Panel</p>
            </div>
        </header>

        <!-- Main Content -->
        <main class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6 lg:mb-8">
                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Total Dokter</p>
                            <p class="text-3xl font-bold text-gray-900"><?= $totalDoctors ?></p>
                        </div>
                        <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center">
                            <i data-lucide="user-check" class="w-8 h-8 text-blue-600"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Total Pasien</p>
                            <p class="text-3xl font-bold text-gray-900"><?= $totalUsers ?></p>
                        </div>
                        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center">
                            <i data-lucide="users" class="w-8 h-8 text-green-600"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Total Janji</p>
                            <p class="text-3xl font-bold text-gray-900"><?= $totalAppointments ?></p>
                        </div>
                        <div class="w-14 h-14 bg-purple-100 rounded-full flex items-center justify-center">
                            <i data-lucide="calendar" class="w-8 h-8 text-purple-600"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 text-sm mb-1">Pending</p>
                            <p class="text-3xl font-bold text-gray-900"><?= $pendingAppointments ?></p>
                        </div>
                        <div class="w-14 h-14 bg-orange-100 rounded-full flex items-center justify-center">
                            <i data-lucide="clock" class="w-8 h-8 text-orange-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Appointments -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900">Janji Temu Terbaru</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Pasien</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Dokter</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Spesialisasi</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Waktu</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <?php foreach ($appointments as $apt): ?>
                            <tr>
                                <td class="px-6 py-4"><?= htmlspecialchars($apt['user_name']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($apt['doctor_name']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($apt['specialty']) ?></td>
                                <td class="px-6 py-4"><?= date('d M Y', strtotime($apt['appointment_date'])) ?></td>
                                <td class="px-6 py-4"><?= date('H:i', strtotime($apt['time_slot'])) ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        <?= $apt['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                                            ($apt['status'] === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                                        <?= ucfirst($apt['status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if ($apt['status'] === 'pending'): ?>
                                        <button onclick="updateStatus(<?= $apt['id'] ?>, 'completed')" 
                                                class="cursor-pointer text-green-600 hover:text-green-700 text-sm mr-2">
                                            Selesai
                                        </button>
                                        <button onclick="updateStatus(<?= $apt['id'] ?>, 'cancelled')" 
                                                class="cursor-pointer text-red-600 hover:text-red-700 text-sm">
                                            Batal
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        lucide.createIcons();

        function updateStatus(id, status) {
            const statusText = status === 'completed' ? 'selesai' : 'dibatalkan';
            showConfirmModal(
                'Update Status Janji Temu?',
                `Apakah Anda yakin ingin mengubah status menjadi ${statusText}?`,
                () => {
                    showLoading(true);
                    const formData = new FormData();
                    formData.append('appointment_id', id);
                    formData.append('status', status);

                    fetch('ajax/update-appointment.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => {
                        if (!r.ok) throw new Error('Network response was not ok');
                        return r.text();
                    })
                    .then(text => {
                        showLoading(false);
                        try {
                            const data = JSON.parse(text);
                            if (data.success) {
                                showToast(data.message, 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                showToast(data.message, 'error');
                            }
                        } catch (e) {
                            console.error('Response:', text);
                            showToast('Terjadi kesalahan pada server', 'error');
                        }
                    })
                    .catch(error => {
                        showLoading(false);
                        showToast('Terjadi kesalahan: ' + error.message, 'error');
                    });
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
                        <i data-lucide="help-circle" class="w-16 h-16 text-blue-600 mx-auto mb-4"></i>
                        <h2 class="text-2xl text-black mb-2">${title}</h2>
                        <p class="text-gray-600">${message}</p>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="closeConfirmModal()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button onclick="confirmAction()" class="flex-1 py-3 bg-[#00c652] text-white rounded-lg hover:bg-[#00b349] transition-colors cursor-pointer">
                            Ya, Lanjutkan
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

        // Toast notification
        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 z-[100] px-6 py-4 rounded-lg shadow-2xl transform transition-all duration-300 translate-x-0 ${
                type === 'success' ? 'bg-green-600' : 'bg-red-600'
            } text-white`;
            toast.innerHTML = `
                <div class="flex items-center gap-3">
                    <i data-lucide="${type === 'success' ? 'check-circle' : 'x-circle'}" class="w-5 h-5"></i>
                    <span>${message}</span>
                </div>
            `;
            document.body.appendChild(toast);
            lucide.createIcons();
            
            setTimeout(() => {
                toast.style.transform = 'translateX(400px)';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Loading overlay
        function showLoading(show = true) {
            let loading = document.getElementById('loadingOverlay');
            if (show) {
                if (!loading) {
                    loading = document.createElement('div');
                    loading.id = 'loadingOverlay';
                    loading.className = 'fixed inset-0 bg-black/50 backdrop-blur-sm z-[99] flex items-center justify-center';
                    loading.innerHTML = `
                        <div class="bg-white rounded-2xl p-8 flex flex-col items-center gap-4">
                            <div class="w-12 h-12 border-4 border-[#00c652] border-t-transparent rounded-full animate-spin"></div>
                            <p class="text-gray-700 font-medium">Memproses...</p>
                        </div>
                    `;
                    document.body.appendChild(loading);
                }
            } else {
                if (loading) loading.remove();
            }
        }
    </script>
</body>
</html>
