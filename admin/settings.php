<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit();
}

$pageTitle = "Pengaturan";

// Get admin data
$admin_id = $_SESSION['admin_id'];
$admin = ambilData("SELECT * FROM admins WHERE id = '$admin_id'")[0];

// Update session admin_image if not set or different from database
if (!isset($_SESSION['admin_image']) || $_SESSION['admin_image'] !== $admin['profile_image']) {
    $_SESSION['admin_image'] = $admin['profile_image'];
}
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
    <script src="../js/main.js"></script>
</head>
<body class="bg-gray-100">
    <?php include 'includes/sidebar.php'; ?>

    <div class="ml-0 lg:ml-64 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="px-4 sm:px-6 lg:px-8 py-4 lg:py-6">
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Pengaturan</h1>
                <p class="text-gray-600 mt-1 text-sm lg:text-base">Kelola profil dan keamanan akun administrator</p>
            </div>
        </header>

        <main class="px-4 sm:px-6 lg:px-8 py-6 lg:py-8">
            <!-- Tab Navigation -->
            <div class="bg-white rounded-2xl shadow-lg mb-6 p-2">
                <div class="flex gap-2">
                    <button onclick="switchTab('profile')" class="tab-button flex-1 px-6 py-3 rounded-lg font-medium transition-colors bg-[#00c652] text-white cursor-pointer">
                        <i data-lucide="user-circle" class="w-5 h-5 inline mr-2"></i>
                        Foto Profil
                    </button>
                    <button onclick="switchTab('password')" class="tab-button flex-1 px-6 py-3 rounded-lg font-medium transition-colors text-gray-700 hover:bg-gray-100 cursor-pointer">
                        <i data-lucide="lock" class="w-5 h-5 inline mr-2"></i>
                        Ubah Password
                    </button>
                    <button onclick="switchTab('danger')" class="tab-button flex-1 px-6 py-3 rounded-lg font-medium transition-colors text-gray-700 hover:bg-gray-100 cursor-pointer">
                        <i data-lucide="alert-triangle" class="w-5 h-5 inline mr-2"></i>
                        Hapus Akun
                    </button>
                </div>
            </div>

            <!-- Profile Photo Tab -->
            <div id="profile" class="tab-content">
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl text-black mb-6">Foto Profil</h2>
                    
                    <div class="flex flex-col md:flex-row items-center gap-8">
                        <!-- Photo Preview -->
                        <div class="text-center">
                            <div id="photoContainer" class="w-32 h-32 rounded-full overflow-hidden border-4 border-[#00c652] bg-gray-50 mx-auto mb-4">
                                <?php
                                $img = $admin['profile_image'] ?? '';
                                $timestamp = time();
                                
                                if (!empty($img) && file_exists('../uploads/admins/' . $img)) {
                                    $adminImage = '../uploads/admins/' . $img . '?t=' . $timestamp;
                                    echo '<img id="currentPhoto" src="' . $adminImage . '" alt="Admin Photo" class="w-full h-full object-cover">';
                                } else {
                                    $adminName = $admin['name'] ?? $_SESSION['admin_name'] ?? 'A';
                                    $firstLetter = strtoupper($adminName[0]);
                                    echo '<div id="currentPhoto" class="w-full h-full bg-gradient-to-br from-[#00c652] to-[#00b349] flex items-center justify-center text-white text-4xl font-bold">' . $firstLetter . '</div>';
                                }
                                ?>
                            </div>
                            <p id="photoStatus" class="text-gray-600">Foto saat ini</p>
                        </div>

                        <!-- Upload Form -->
                        <div class="flex-1 w-full">
                            <form id="photoForm" enctype="multipart/form-data" class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 mb-2">Pilih Foto Baru</label>
                                    <input type="file" id="photoInput" name="profile_photo" accept="image/jpeg,image/jpg,image/png"
                                           class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-[#00c652] focus:outline-none"
                                           onchange="previewPhoto(this)">
                                    <p class="text-gray-500 text-sm mt-2">Format: JPG, PNG. Maksimal 2MB.</p>
                                </div>

                                <div class="flex gap-3">
                                    <button type="button" onclick="uploadPhoto()" id="uploadBtn" disabled class="px-6 py-3 bg-[#00c652] text-white rounded-lg hover:bg-[#00b349] transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed cursor-pointer">
                                        Upload Foto
                                    </button>
                                    <button type="button" onclick="deletePhoto()" class="px-6 py-3 border-2 border-red-500 text-red-500 rounded-lg hover:bg-red-50 transition-colors cursor-pointer">
                                        Hapus Foto
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Change Password Tab -->
            <div id="password" class="tab-content hidden">
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl text-black mb-6">Ubah Password</h2>
                    
                    <form id="passwordForm" onsubmit="changePassword(event)" class="space-y-4 max-w-lg">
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
            </div>

            <!-- Delete Account Tab -->
            <div id="danger" class="tab-content hidden">
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <h2 class="text-2xl text-black mb-6">Hapus Akun</h2>
                    
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <div class="flex gap-3">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-red-800 font-medium mb-1">Peringatan!</p>
                                <p class="text-red-700 text-sm">Tindakan ini tidak dapat dibatalkan. Akun administrator dan semua data terkait akan dihapus secara permanen.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="max-w-lg">
                        <button onclick="confirmDeleteAccount()" class="w-full bg-red-600 text-white py-3 rounded-lg hover:bg-red-700 transition-colors cursor-pointer">
                            Hapus Akun Saya
                        </button>
                    </div>
                </div>
            </div>
        </main>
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
        lucide.createIcons();

        // Loading overlay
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

        // Toast notification
        function showToast(message, type = 'success') {
            const bgColor = type === 'success' ? 'bg-green-600' : 'bg-red-600';
            const icon = type === 'success' ? 'check-circle' : 'alert-circle';
            
            const toastHtml = `
                <div id="toast" class="fixed top-4 right-4 ${bgColor} text-white px-6 py-4 rounded-lg shadow-2xl z-[70] flex items-center gap-3 animate-slide-in">
                    <i data-lucide="${icon}" class="w-5 h-5"></i>
                    <span>${message}</span>
                </div>
            `;
            
            // Remove existing toast
            const existingToast = document.getElementById('toast');
            if (existingToast) existingToast.remove();
            
            document.body.insertAdjacentHTML('beforeend', toastHtml);
            lucide.createIcons();
            
            setTimeout(() => {
                const toast = document.getElementById('toast');
                if (toast) {
                    toast.style.animation = 'slide-out 0.3s ease-out forwards';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 3000);
        }

        // Tab Management with URL Hash Persistence
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });
            
            // Show selected tab
            const selectedTab = document.getElementById(tabName);
            if (selectedTab) {
                selectedTab.classList.remove('hidden');
            }
            
            // Update all buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('bg-[#00c652]', 'text-white');
                btn.classList.add('text-gray-700');
            });
            
            // Activate clicked button
            const buttons = document.querySelectorAll('.tab-button');
            buttons.forEach(btn => {
                const onclickAttr = btn.getAttribute('onclick');
                if (onclickAttr && onclickAttr.includes(`'${tabName}'`)) {
                    btn.classList.add('bg-[#00c652]', 'text-white');
                    btn.classList.remove('text-gray-700');
                }
            });
            
            // Update URL hash and save to sessionStorage
            if (window.location.hash !== '#' + tabName) {
                window.location.hash = tabName;
            }
            sessionStorage.setItem('currentAdminTab', tabName);
            
            lucide.createIcons();
        }

        // Load tab from URL hash on page load
        window.addEventListener('DOMContentLoaded', function() {
            let hash = window.location.hash.substring(1);
            const validTabs = ['profile', 'password', 'danger'];
            
            // If no hash, try sessionStorage
            if (!hash || !validTabs.includes(hash)) {
                const savedTab = sessionStorage.getItem('currentAdminTab');
                if (savedTab && validTabs.includes(savedTab)) {
                    hash = savedTab;
                    window.location.hash = hash;
                }
            }
            
            // Switch to tab if valid
            if (hash && validTabs.includes(hash)) {
                switchTab(hash);
            } else {
                switchTab('profile');
            }
        });

        // Handle hash changes
        window.addEventListener('hashchange', function() {
            const hash = window.location.hash.substring(1);
            const validTabs = ['profile', 'password', 'danger'];
            if (hash && validTabs.includes(hash)) {
                switchTab(hash);
            }
        });

        // Photo preview
        function previewPhoto(input) {
            const file = input.files[0];
            const photoContainer = document.getElementById('photoContainer');
            const photoStatus = document.getElementById('photoStatus');
            const uploadBtn = document.getElementById('uploadBtn');
            
            if (file) {
                // Validate file
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                if (!validTypes.includes(file.type)) {
                    showToast('Format file harus JPG atau PNG!', 'error');
                    input.value = '';
                    return;
                }
                
                if (file.size > maxSize) {
                    showToast('Ukuran file maksimal 2MB!', 'error');
                    input.value = '';
                    return;
                }
                
                // Show preview by replacing current photo
                const reader = new FileReader();
                reader.onload = function(e) {
                    photoContainer.innerHTML = '<img id="currentPhoto" src="' + e.target.result + '" alt="Preview" class="w-full h-full object-cover">';
                    photoStatus.textContent = 'Preview (belum tersimpan)';
                    photoStatus.classList.remove('text-gray-600');
                    photoStatus.classList.add('text-orange-600', 'font-medium');
                    uploadBtn.disabled = false;
                };
                reader.readAsDataURL(file);
            } else {
                uploadBtn.disabled = true;
            }
        }

        // Upload photo
        function uploadPhoto() {
            const formData = new FormData();
            const photoInput = document.getElementById('photoInput');
            const file = photoInput.files[0];
            
            if (!file) {
                showToast('Pilih foto terlebih dahulu', 'error');
                return;
            }
            
            formData.append('profile_photo', file);
            formData.append('action', 'upload_photo');
            
            showLoading();
            
            fetch('ajax/update-admin-profile.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if (data.success) {
                    showToast(data.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat upload foto', 'error');
            });
        }

        // Delete photo
        function deletePhoto() {
            showConfirmModal(
                'Hapus Foto Profil?',
                'Apakah Anda yakin ingin menghapus foto profil?',
                () => {
                    showLoading();
                    fetch('ajax/update-admin-profile.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'action=delete_photo'
                    })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();
                        if (data.success) {
                            showToast(data.message, 'success');
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            showToast(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        hideLoading();
                        console.error('Error:', error);
                        showToast('Terjadi kesalahan', 'error');
                    });
                }
            );
        }

        // Toggle password visibility
        function togglePasswordVisibility(inputId) {
            const input = document.getElementById(inputId);
            const icon = input.nextElementSibling.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            
            lucide.createIcons();
        }

        // Change password
        function changePassword(event) {
            event.preventDefault();
            
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Validation
            if (newPassword !== confirmPassword) {
                showToast('Password baru tidak cocok!', 'error');
                return;
            }
            
            if (newPassword.length < 6) {
                showToast('Password minimal 6 karakter!', 'error');
                return;
            }
            
            showLoading();
            
            // Send request
            fetch('ajax/update-admin-profile.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=change_password&current_password=${encodeURIComponent(currentPassword)}&new_password=${encodeURIComponent(newPassword)}`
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
                console.error('Error:', error);
                showToast('Terjadi kesalahan', 'error');
            });
        }

        // Confirm delete account
        function confirmDeleteAccount() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.getElementById('deletePassword').value = '';
            lucide.createIcons();
        }

        // Close delete modal
        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Delete account
        function deleteAccount(event) {
            event.preventDefault();
            
            const password = document.getElementById('deletePassword').value;
            
            if (!password) {
                showToast('Masukkan password!', 'error');
                return;
            }
            
            showLoading();
            
            fetch('ajax/update-admin-profile.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=delete_account&password=${encodeURIComponent(password)}`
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
                console.error('Error:', error);
                showToast('Terjadi kesalahan', 'error');
            });
        }

        // Close modal on backdrop click
        document.getElementById('deleteModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Custom Confirm Modal
        function showConfirmModal(title, message, onConfirm) {
            const modal = document.createElement('div');
            modal.id = 'customConfirmModal';
            modal.className = 'fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8" onclick="event.stopPropagation()">
                    <div class="text-center mb-6">
                        <i data-lucide="alert-triangle" class="w-16 h-16 text-orange-600 mx-auto mb-4"></i>
                        <h2 class="text-2xl text-black mb-2">${title}</h2>
                        <p class="text-gray-600">${message}</p>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="closeConfirmModalCustom()" class="flex-1 py-3 border-2 border-gray-300 rounded-lg hover:bg-gray-50 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button onclick="confirmActionCustom()" class="flex-1 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors cursor-pointer">
                            Ya, Hapus
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            lucide.createIcons();
            
            window.confirmActionCustom = () => {
                closeConfirmModalCustom();
                onConfirm();
            };
            
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeConfirmModalCustom();
            });
        }

        function closeConfirmModalCustom() {
            const modal = document.getElementById('customConfirmModal');
            if (modal) modal.remove();
        }
    </script>
</body>
</html>
