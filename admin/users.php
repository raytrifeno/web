<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit();
}

// Get all users dengan mysqli
$usersQuery = "SELECT * FROM users ORDER BY created_at DESC";
$users = ambilData($usersQuery);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Users - Hospital Admin</title>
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
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Data Pengguna</h1>
                <p class="text-gray-600 mt-1 text-sm lg:text-base">Kelola akun pengguna terdaftar</p>
            </div>
        </header>
        <main class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Telepon</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Golongan Darah</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Tgl Daftar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="px-6 py-4 font-medium"><?= htmlspecialchars($user['name']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($user['email']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($user['blood_type'] ?? '-') ?></td>
                        <td class="px-6 py-4"><?= date('d M Y', strtotime($user['created_at'])) ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded text-xs font-medium <?= $user['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                <?= $user['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <button onclick="viewUser(<?= $user['id'] ?>)" class="text-blue-600 hover:text-blue-700 mr-3 cursor-pointer">Detail</button>
                            <?php if ($user['is_active']): ?>
                                <button onclick="toggleUser(<?= $user['id'] ?>, 0)" class="text-red-600 hover:text-red-700 cursor-pointer">Nonaktifkan</button>
                            <?php else: ?>
                                <button onclick="toggleUser(<?= $user['id'] ?>, 1)" class="text-green-600 hover:text-green-700 cursor-pointer">Aktifkan</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div id="userModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4" onclick="closeModal()">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-8" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold">Detail Pengguna</h2>
                <button onclick="closeModal()" class="p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            <div id="userDetail"></div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4" onclick="closeConfirmModal()">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8" onclick="event.stopPropagation()">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="alert-circle" class="w-8 h-8 text-yellow-600"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Konfirmasi</h2>
                <p class="text-gray-600" id="confirmMessage"></p>
            </div>
            
            <div class="flex gap-3">
                <button onclick="closeConfirmModal()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                    Batal
                </button>
                <button id="confirmBtn" class="flex-1 py-3 bg-[#00c652] text-white rounded-lg hover:bg-[#00b349] transition-colors cursor-pointer">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function viewUser(id) {
            showLoading();
            fetch('ajax/users.php?action=detail&id=' + id)
            .then(r => r.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    const user = data.user;
                    document.getElementById('userDetail').innerHTML = `
                        <div class="grid grid-cols-2 gap-4">
                            <div><strong>Nama:</strong><br>${user.name}</div>
                            <div><strong>Email:</strong><br>${user.email}</div>
                            <div><strong>Telepon:</strong><br>${user.phone || '-'}</div>
                            <div><strong>Tanggal Lahir:</strong><br>${user.birth_date || '-'}</div>
                            <div><strong>Golongan Darah:</strong><br>${user.blood_type || '-'}</div>
                            <div><strong>Kontak Darurat:</strong><br>${user.emergency_contact || '-'}</div>
                            <div class="col-span-2"><strong>Alamat:</strong><br>${user.address || '-'}</div>
                            <div class="col-span-2"><strong>Alergi:</strong><br>${user.allergies || '-'}</div>
                        </div>
                    `;
                    document.getElementById('userModal').classList.remove('hidden');
                    document.getElementById('userModal').classList.add('flex');
                    lucide.createIcons();
                } else {
                    showToast(data.message || 'Gagal memuat data', 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat memuat data', 'error');
            });
        }

        function closeModal() {
            document.getElementById('userModal').classList.add('hidden');
            document.getElementById('userModal').classList.remove('flex');
        }

        let pendingToggle = null;

        function toggleUser(id, status) {
            const statusText = status == 1 ? 'mengaktifkan' : 'menonaktifkan';
            document.getElementById('confirmMessage').textContent = `Apakah Anda yakin ingin ${statusText} pengguna ini?`;
            
            pendingToggle = { id, status };
            
            document.getElementById('confirmModal').classList.remove('hidden');
            document.getElementById('confirmModal').classList.add('flex');
            lucide.createIcons();
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').classList.add('hidden');
            document.getElementById('confirmModal').classList.remove('flex');
            pendingToggle = null;
        }

        function executeToggle() {
            if (!pendingToggle) return;
            
            const { id, status } = pendingToggle;
            closeConfirmModal();
            showLoading();
            
            fetch('ajax/users.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `action=toggle&id=${id}&status=${status}`
            })
            .then(r => r.json())
            .then(data => {
                hideLoading();
                showToast(data.message, data.success ? 'success' : 'error');
                if (data.success) setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showToast('Terjadi kesalahan', 'error');
            });
        }

        document.getElementById('confirmBtn').addEventListener('click', executeToggle);
    </script>
</body>
</html>
