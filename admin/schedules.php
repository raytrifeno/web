<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit();
}

// Get all doctors dengan mysqli
$doctorsQuery = "SELECT d.*, s.name as specialty FROM doctors d JOIN specializations s ON d.specialization_id = s.id WHERE d.is_active = 1 ORDER BY d.name";
$doctors = ambilData($doctorsQuery);

// Get selected doctor schedules
$selectedDoctor = $_GET['doctor_id'] ?? 0;
$schedules = [];
if ($selectedDoctor) {
    $selectedDoctor = bersihkanInput($selectedDoctor);
    $schedulesQuery = "SELECT * FROM doctor_schedules WHERE doctor_id = '$selectedDoctor' ORDER BY 
            FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'), 
            time_slot";
    $schedules = ambilData($schedulesQuery);
}

$days = ['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal - Hospital Admin</title>
    <link rel="icon" type="image/png" href="../assets/logo-alt.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="../assets/js/main.js"></script>
</head>
<body class="bg-gray-100">
    <?php include 'includes/sidebar.php'; ?>

    <div class="ml-0 lg:ml-64 min-h-screen">
        <header class="bg-white shadow-sm">
            <div class="px-4 sm:px-6 lg:px-8 py-4 lg:py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Kelola Jadwal Dokter</h1>
                        <p class="text-gray-600 mt-1 text-sm lg:text-base">Atur jadwal praktik dokter</p>
                    </div>
                    <?php if ($selectedDoctor): ?>
                    <button onclick="openAddModal()" class="bg-[#00c652] text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg hover:bg-[#00b349] cursor-pointer whitespace-nowrap">
                        <i data-lucide="plus" class="w-5 h-5 inline mr-2"></i><span class="text-sm sm:text-base">Tambah Jadwal</span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <main class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

        <!-- Doctor Selection -->
        <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
            <label class="block text-gray-700 mb-2 font-medium">Pilih Dokter:</label>
            <select onchange="window.location.href='schedules.php?doctor_id='+this.value" class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                <option value="">-- Pilih Dokter --</option>
                <?php foreach ($doctors as $doc): ?>
                    <option value="<?= $doc['id'] ?>" <?= $selectedDoctor == $doc['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($doc['name']) ?> - <?= htmlspecialchars($doc['specialty']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($selectedDoctor && !empty($schedules)): ?>
        <!-- Schedules Table -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Hari</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    <?php foreach ($schedules as $sched): ?>
                    <tr>
                        <td class="px-6 py-4"><?= $days[$sched['day_of_week']] ?></td>
                        <td class="px-6 py-4"><?= date('H:i', strtotime($sched['time_slot'])) ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-medium <?= $sched['is_available'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                <?= $sched['is_available'] ? 'Tersedia' : 'Tidak Tersedia' ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <button onclick='editSchedule(<?= json_encode($sched) ?>)' class="text-blue-600 hover:text-blue-700 mr-3 cursor-pointer">Edit</button>
                            <button onclick="deleteSchedule(<?= $sched['id'] ?>)" class="text-red-600 hover:text-red-700 cursor-pointer">Hapus</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
        <?php elseif ($selectedDoctor): ?>
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <i data-lucide="calendar-x" class="w-16 h-16 text-gray-300 mx-auto mb-4"></i>
            <p class="text-gray-600 mb-4">Belum ada jadwal untuk dokter ini</p>
            <button onclick="openAddModal()" class="bg-[#00c652] text-white px-6 py-3 rounded-lg hover:bg-[#00b349]">
                Tambah Jadwal Pertama
            </button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Modal -->
    <div id="schedModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-8" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold" id="modalTitle">Tambah Jadwal</h2>
                <button onclick="closeModal()" class="p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <form id="schedForm" class="space-y-4">
                <input type="hidden" id="schedId">
                <input type="hidden" id="doctorId" value="<?= $selectedDoctor ?>">
                
                <div>
                    <label class="block text-gray-700 mb-2">Hari *</label>
                    <select id="schedDay" required class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                        <option value="">Pilih Hari</option>
                        <?php foreach ($days as $key => $val): ?>
                            <option value="<?= $key ?>"><?= $val ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 mb-2">Waktu *</label>
                    <input type="time" id="schedTime" required class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none">
                </div>

                <div>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" id="schedAvailable" checked class="w-4 h-4 text-[#00c652] rounded">
                        <span>Tersedia</span>
                    </label>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 cursor-pointer">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#00c652] text-white rounded-lg hover:bg-[#00b349] cursor-pointer">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Confirm Modal
        function showConfirmModal(title, message, onConfirm) {
            const modal = document.createElement('div');
            modal.id = 'customConfirmModal';
            modal.className = 'fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] flex items-center justify-center p-4';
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

        // Toast notification
        function showToast(message, type = 'success') {
            const bgColor = type === 'success' ? 'bg-green-600' : 'bg-red-600';
            const icon = type === 'success' ? 'check-circle' : 'alert-circle';
            
            const toastHtml = `
                <div id="toast" class="fixed top-4 right-4 ${bgColor} text-white px-6 py-4 rounded-lg shadow-2xl z-[70] flex items-center gap-3">
                    <i data-lucide="${icon}" class="w-5 h-5"></i>
                    <span>${message}</span>
                </div>
            `;
            
            const existingToast = document.getElementById('toast');
            if (existingToast) existingToast.remove();
            
            document.body.insertAdjacentHTML('beforeend', toastHtml);
            lucide.createIcons();
            
            setTimeout(() => {
                const toast = document.getElementById('toast');
                if (toast) toast.remove();
            }, 3000);
        }

        // Loading helpers
        function showLoading() {
            const loadingHtml = `
                <div id="loadingOverlay" class="fixed inset-0 bg-black/30 backdrop-blur-sm z-[60] flex items-center justify-center">
                    <div class="bg-white rounded-xl p-6 shadow-2xl">
                        <div class="flex items-center gap-3">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-[#00c652]"></div>
                            <span class="text-gray-700 font-medium">Memproses...</span>
                        </div>
                    </div>
                </div>
            `;
            if (!document.getElementById('loadingOverlay')) {
                document.body.insertAdjacentHTML('beforeend', loadingHtml);
            }
        }

        function hideLoading() {
            const overlay = document.getElementById('loadingOverlay');
            if (overlay) overlay.remove();
        }

        function openAddModal() {
            if (!document.getElementById('doctorId').value) {
                showToast('Pilih dokter terlebih dahulu', 'error');
                return;
            }
            document.getElementById('modalTitle').textContent = 'Tambah Jadwal';
            document.getElementById('schedForm').reset();
            document.getElementById('schedId').value = '';
            document.getElementById('schedModal').classList.remove('hidden');
            document.getElementById('schedModal').classList.add('flex');
        }

        function editSchedule(sched) {
            document.getElementById('modalTitle').textContent = 'Edit Jadwal';
            document.getElementById('schedId').value = sched.id;
            document.getElementById('schedDay').value = sched.day_of_week;
            document.getElementById('schedTime').value = sched.time_slot.substring(0, 5);
            document.getElementById('schedAvailable').checked = sched.is_available == 1;
            document.getElementById('schedModal').classList.remove('hidden');
            document.getElementById('schedModal').classList.add('flex');
            lucide.createIcons();
        }

        function closeModal() {
            document.getElementById('schedModal').classList.add('hidden');
        }

        function deleteSchedule(id) {
            showConfirmModal(
                'Hapus Jadwal?',
                'Apakah Anda yakin ingin menghapus jadwal praktek ini?',
                () => {
                    showLoading();
                    fetch('ajax/schedules.php', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: 'action=delete&id=' + id
                    })
                    .then(r => r.json())
                    .then(data => {
                        hideLoading();
                        showToast(data.message, data.success ? 'success' : 'error');
                        if (data.success) setTimeout(() => location.reload(), 1000);
                    });
                }
            );
        }

        document.getElementById('schedForm').addEventListener('submit', function(e) {
            e.preventDefault();
            showLoading();
            const id = document.getElementById('schedId').value;
            const formData = new FormData();
            formData.append('action', id ? 'update' : 'create');
            formData.append('id', id);
            formData.append('doctor_id', document.getElementById('doctorId').value);
            formData.append('day_of_week', document.getElementById('schedDay').value);
            formData.append('time_slot', document.getElementById('schedTime').value);
            if (document.getElementById('schedAvailable').checked) formData.append('is_available', '1');

            fetch('ajax/schedules.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                hideLoading();
                showToast(data.message, data.success ? 'success' : 'error');
                if (data.success) setTimeout(() => location.reload(), 1000);
            });
        });

        document.getElementById('schedModal').addEventListener('click', closeModal);
    </script>
</body>
</html>
