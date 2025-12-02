<?php
session_start();
require_once '../config/db.php';

// Handle registration request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    header('Content-Type: application/json');
    
    $name = $_POST['fullName'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $birthDate = $_POST['dateOfBirth'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Bersihkan input untuk keamanan
    $name = bersihkanInput($name);
    $email = bersihkanInput($email);
    $phone = bersihkanInput($phone);
    $birthDate = bersihkanInput($birthDate);
    
    // Check if email already exists dengan mysqli
    $checkQuery = "SELECT id FROM users WHERE email = '$email'";
    $emailCheck = ambilData($checkQuery);
    
    if (!empty($emailCheck)) {
        echo json_encode(['success' => false, 'message' => 'Email sudah terdaftar']);
        exit();
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $insertQuery = "INSERT INTO users (email, password, name, phone, birth_date, profile_image) 
                   VALUES ('$email', '$hashedPassword', '$name', '$phone', '$birthDate', 'default-avatar.png')";
    
    if (jalankanQuery($insertQuery)) {
        echo json_encode(['success' => true, 'message' => 'Pendaftaran berhasil']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan sistem']);
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Anahita Hospital</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/logo-alt.png">
    
    <!-- Tailwind CSS v4.1 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="min-h-screen flex">
    <!-- Left Side - Image -->
    <div class="hidden lg:block lg:w-1/2 relative fade-in-left">
        <img src="../assets/hero-bg.png" 
             alt="Hospital" 
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-[#00c652]/90 to-[#00b349]/90 flex items-center justify-center p-16">
            <div class="text-white text-center">
                <h2 class="text-5xl mb-6 fade-in-up" style="animation-delay: 0.3s;">Bergabunglah dengan Kami</h2>
                <p class="text-xl text-white/90 mb-8 fade-in-up" style="animation-delay: 0.5s;">
                    Dapatkan akses ke layanan kesehatan lengkap dan mudah dalam satu platform
                </p>
                <div class="space-y-6 text-left max-w-md mx-auto fade-in-up" style="animation-delay: 0.7s;">
                    <?php
                    $benefits = [
                        'Konsultasi online dengan dokter profesional',
                        'Jadwal janji temu yang fleksibel',
                        'Riwayat kesehatan terintegrasi',
                        'Pemesanan obat online'
                    ];
                    foreach ($benefits as $index => $benefit) {
                        echo '<div class="flex items-center gap-3 fade-in-left" style="animation-delay: ' . (0.8 + $index * 0.1) . 's;">';
                        echo '<div class="bg-white/20 rounded-full p-2">';
                        echo '<i data-lucide="check" class="w-5 h-5"></i>';
                        echo '</div>';
                        echo '<span class="text-lg">' . $benefit . '</span>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side - Form -->
    <div class="w-full lg:w-1/2 flex flex-col">
        <!-- Header -->
        <div class="p-6 lg:p-8">
            <a href="../index.php" class="flex items-center gap-2 text-gray-600 hover:text-[#00c652] transition-all hover:-translate-x-1 cursor-pointer">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
                <span>Kembali</span>
            </a>
        </div>

        <!-- Form Container -->
        <div class="flex-1 flex items-center justify-center px-6 lg:px-16 py-12 overflow-y-auto">
            <div class="w-full max-w-md fade-in-up">
                <!-- Logo -->
                <div class="flex items-center gap-3 mb-8">
                    <img src="../assets/logo.png" alt="Anahita Hospital" class="h-12 w-auto object-contain" onerror="this.style.display='none'">
                    <span class="text-2xl text-[#222222]">Anahita Hospital</span>
                </div>

                <!-- Title -->
                <div class="mb-8 fade-in-up" style="animation-delay: 0.1s;">
                    <h1 class="text-4xl text-black mb-2">Daftar Akun</h1>
                    <p class="text-gray-600">Buat akun baru untuk mengakses layanan kami</p>
                </div>

                <!-- Form -->
                <form id="registerForm" class="space-y-5">
                    <!-- Full Name -->
                    <div class="fade-in-right" style="animation-delay: 0.2s;">
                        <label class="block text-gray-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                            <input type="text" id="fullName" name="fullName" required
                                   placeholder="Nama lengkap Anda"
                                   class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#00c652] transition-colors">
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                    </div>

                    <!-- Email -->
                    <div class="fade-in-right" style="animation-delay: 0.25s;">
                        <label class="block text-gray-700 mb-2">Email</label>
                        <div class="relative">
                            <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                            <input type="email" id="email" name="email" required
                                   placeholder="nama@email.com"
                                   class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#00c652] transition-colors">
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                    </div>

                    <!-- Phone & Date of Birth -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="fade-in-right" style="animation-delay: 0.3s;">
                            <label class="block text-gray-700 mb-2">Nomor Telepon</label>
                            <div class="relative">
                                <i data-lucide="phone" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                                <input type="tel" id="phone" name="phone" required
                                       placeholder="08123456789"
                                       class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#00c652] transition-colors">
                            </div>
                            <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                        </div>

                        <div class="fade-in-right" style="animation-delay: 0.35s;">
                            <label class="block text-gray-700 mb-2">Tanggal Lahir</label>
                            <div class="relative">
                                <i data-lucide="calendar" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                                <input type="date" id="dateOfBirth" name="dateOfBirth" required
                                       class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#00c652] transition-colors">
                            </div>
                            <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="fade-in-right" style="animation-delay: 0.4s;">
                        <label class="block text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                            <input type="password" id="password" name="password" required
                                   placeholder="Minimal 6 karakter"
                                   class="w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#00c652] transition-colors">
                            <button type="button" onclick="togglePassword(this)"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                    </div>

                    <!-- Confirm Password -->
                    <div class="fade-in-right" style="animation-delay: 0.45s;">
                        <label class="block text-gray-700 mb-2">Konfirmasi Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                            <input type="password" id="confirmPassword" name="confirm_password" required
                                   placeholder="Ulangi password"
                                   class="w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#00c652] transition-colors">
                            <button type="button" onclick="togglePassword(this)"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="fade-in" style="animation-delay: 0.5s;">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" id="agreeTerms" name="agreeTerms" class="w-4 h-4 mt-1 accent-[#00c652]">
                            <span class="text-gray-700 text-sm">
                                Saya setuju dengan 
                                <a href="#" class="text-[#00c652] hover:underline cursor-pointer">syarat dan ketentuan</a> 
                                dan 
                                <a href="#" class="text-[#00c652] hover:underline cursor-pointer">kebijakan privasi</a>
                            </span>
                        </label>
                        <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-[#00c652] text-white py-4 rounded-lg hover:bg-[#00b349] transition-all btn-hover shadow-lg cursor-pointer fade-in-up" 
                            style="animation-delay: 0.5s;">
                        Daftar Sekarang
                    </button>

                    <!-- Login Link -->
                    <p class="text-center text-gray-600 fade-in" style="animation-delay: 0.6s;">
                        Sudah punya akun? 
                        <a href="login.php" class="text-[#00c652] hover:underline cursor-pointer">Masuk di sini</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    
    <!-- Main JavaScript -->
    <script src="../assets/js/main.js"></script>
    
    <!-- Register Form Handler -->
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const fullName = document.getElementById('fullName');
            const email = document.getElementById('email');
            const phone = document.getElementById('phone');
            const dateOfBirth = document.getElementById('dateOfBirth');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirmPassword');
            const agreeTerms = document.getElementById('agreeTerms');
            
            let isValid = true;

            // Clear previous errors
            [fullName, email, phone, dateOfBirth, password, confirmPassword].forEach(clearError);

            // Validate full name
            if (!fullName.value) {
                showError(fullName, 'Nama lengkap harus diisi');
                isValid = false;
            }

            // Validate email
            if (!email.value) {
                showError(email, 'Email harus diisi');
                isValid = false;
            } else if (!validateEmail(email.value)) {
                showError(email, 'Email tidak valid');
                isValid = false;
            }

            // Validate phone
            if (!phone.value) {
                showError(phone, 'Nomor telepon harus diisi');
                isValid = false;
            } else if (!validatePhone(phone.value)) {
                showError(phone, 'Nomor telepon tidak valid (10-13 digit)');
                isValid = false;
            }

            // Validate date of birth
            if (!dateOfBirth.value) {
                showError(dateOfBirth, 'Tanggal lahir harus diisi');
                isValid = false;
            }

            // Validate password
            if (!password.value) {
                showError(password, 'Password harus diisi');
                isValid = false;
            } else if (password.value.length < 8) {
                showError(password, 'Password minimal 8 karakter');
                isValid = false;
            }

            // Validate confirm password
            if (password.value !== confirmPassword.value) {
                showError(confirmPassword, 'Password tidak cocok');
                isValid = false;
            }

            // Validate terms
            if (!agreeTerms.checked) {
                const errorMsg = document.createElement('p');
                errorMsg.className = 'error-message text-red-500 text-sm mt-1';
                errorMsg.textContent = 'Anda harus menyetujui syarat dan ketentuan';
                agreeTerms.parentElement.parentElement.appendChild(errorMsg);
                isValid = false;
            }

            if (isValid) {
                showLoading();
                
                // Create form data
                const formData = new URLSearchParams();
                formData.append('action', 'register');
                formData.append('fullName', fullName.value);
                formData.append('email', email.value);
                formData.append('phone', phone.value);
                formData.append('dateOfBirth', dateOfBirth.value);
                formData.append('password', password.value);
                
                // Send registration request
                fetch('register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: formData.toString()
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    
                    if (data.success) {
                        showToast('Pendaftaran berhasil! Silakan login.', 'success');
                        setTimeout(() => {
                            window.location.href = 'login.php';
                        }, 1500);
                    } else {
                        showToast(data.message, 'error');
                    }
                })
                .catch(error => {
                    hideLoading();
                    showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
                });
            }
        });
    </script>
</body>
</html>
