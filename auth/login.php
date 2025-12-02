<?php
session_start();
require_once '../config/db.php';

// Handle login request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    header('Content-Type: application/json');
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Get user from database dengan mysqli
    $email = bersihkanInput($email);
    $query = "SELECT id, email, password, name, profile_image FROM users WHERE email = '$email' AND is_active = 1";
    $users = ambilData($query);
    $user = count($users) > 0 ? $users[0] : null;
    
    if ($user && password_verify($password, $user['password'])) {
        // Login successful
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_image'] = $user['profile_image'];
        
        echo json_encode(['success' => true, 'message' => 'Login berhasil']);
    } else {
        // Login failed
        echo json_encode(['success' => false, 'message' => 'Email atau password salah']);
    }
    exit();
}

// Redirect if already logged in
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in']) {
    header('Location: ../profile.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Anahita Hospital</title>
    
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
    <!-- Left Side - Form -->
    <div class="w-full lg:w-1/2 flex flex-col">
        <!-- Header -->
        <div class="p-6 lg:p-8">
            <a href="../index.php" class="flex items-center gap-2 text-gray-600 hover:text-[#00c652] transition-all hover:-translate-x-1 cursor-pointer">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
                <span>Kembali</span>
            </a>
        </div>

        <!-- Form Container -->
        <div class="flex-1 flex items-center justify-center px-6 lg:px-16 py-12">
            <div class="w-full max-w-md fade-in-up">
                <!-- Logo -->
                <div class="flex items-center gap-3 mb-8">
                    <img src="../assets/logo.png" alt="Anahita Hospital" class="h-12 w-auto object-contain" onerror="this.style.display='none'">
                    <span class="text-2xl text-[#222222]">Anahita Hospital</span>
                </div>

                <!-- Title -->
                <div class="mb-8 fade-in-up" style="animation-delay: 0.1s;">
                    <h1 class="text-4xl text-black mb-2">Selamat Datang</h1>
                    <p class="text-gray-600">Masuk ke akun Anda untuk melanjutkan</p>
                </div>

                <!-- Form -->
                <form id="loginForm" class="space-y-6">
                    <!-- Email Field -->
                    <div class="fade-in-left" style="animation-delay: 0.2s;">
                        <label class="block text-gray-700 mb-2">Email</label>
                        <div class="relative">
                            <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                            <input type="email" id="loginEmail" name="email" required
                                   placeholder="nama@email.com"
                                   class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#00c652] transition-colors">
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                    </div>

                    <!-- Password Field -->
                    <div class="fade-in-left" style="animation-delay: 0.3s;">
                        <label class="block text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                            <input type="password" id="loginPassword" name="password" required
                                   placeholder="Masukkan password"
                                   class="w-full pl-12 pr-12 py-4 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#00c652] transition-colors">
                            <button type="button" onclick="togglePassword(this)" 
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                                <i data-lucide="eye" class="w-5 h-5"></i>
                            </button>
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1 hidden"></p>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between fade-in" style="animation-delay: 0.4s;">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 accent-[#00c652]">
                            <span class="text-gray-700">Ingat saya</span>
                        </label>
                        <a href="#" class="text-[#00c652] hover:underline cursor-pointer">Lupa password?</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="cursor-pointer w-full bg-[#00c652] text-white py-3 rounded-lg hover:bg-[#00b349] transition-all shadow-lg btn-hover fade-in-up" 
                            style="animation-delay: 0.5s;">
                        Masuk
                    </button>

                    <!-- Divider -->
                    <div class="relative fade-in" style="animation-delay: 0.6s;">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500">Atau masuk dengan</span>
                        </div>
                    </div>

                    <!-- Social Login -->
                    <div class="grid grid-cols-2 gap-4 fade-in-up" style="animation-delay: 0.7s;">
                        <button type="button" class="flex items-center justify-center gap-2 border-2 border-gray-200 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            <span class="text-gray-700">Google</span>
                        </button>
                        <button type="button" class="flex items-center justify-center gap-2 border-2 border-gray-200 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5" fill="#1877F2" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            <span class="text-gray-700">Facebook</span>
                        </button>
                    </div>

                    <!-- Register Link -->
                    <p class="text-center text-gray-600 fade-in" style="animation-delay: 0.8s;">
                        Belum punya akun? 
                        <a href="register.php" class="text-[#00c652] hover:underline cursor-pointer">Daftar sekarang</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Side - Image -->
    <div class="hidden lg:block lg:w-1/2 relative fade-in-right">
        <img src="../assets/hero-bg.png" 
             alt="Hospital" 
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-[#00c652]/90 to-[#00b349]/90 flex items-center justify-center p-16">
            <div class="text-white text-center max-w-lg">
                <h2 class="text-5xl mb-6 fade-in-up" style="animation-delay: 0.3s;">Akses Mudah ke Layanan Kesehatan</h2>
                <p class="text-xl text-white/90 mb-8 fade-in-up" style="animation-delay: 0.5s;">
                    Kelola kesehatan Anda dengan mudah melalui platform digital kami
                </p>
                <div class="space-y-6 text-left fade-in-up" style="animation-delay: 0.7s;">
                    <?php
                    $features = [
                        'Buat janji temu online dengan mudah',
                        'Akses riwayat medis Anda kapan saja',
                        'Konsultasi dengan dokter profesional',
                        'Kelola resep dan pembelian obat'
                    ];
                    foreach ($features as $index => $feature) {
                        echo '<div class="flex items-center gap-3 fade-in-left" style="animation-delay: ' . (0.8 + $index * 0.1) . 's;">';
                        echo '<div class="bg-white/20 rounded-full p-2">';
                        echo '<i data-lucide="check" class="w-5 h-5"></i>';
                        echo '</div>';
                        echo '<span class="text-lg">' . $feature . '</span>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    
    <!-- Main JavaScript -->
    <script src="../assets/js/main.js"></script>
    
    <!-- Login Form Handler -->
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail');
            const password = document.getElementById('loginPassword');
            let isValid = true;

            // Clear previous errors
            clearError(email);
            clearError(password);

            // Validate email
            if (!email.value) {
                showError(email, 'Email harus diisi');
                isValid = false;
            } else if (!validateEmail(email.value)) {
                showError(email, 'Email tidak valid');
                isValid = false;
            }

            // Validate password
            if (!password.value) {
                showError(password, 'Password harus diisi');
                isValid = false;
            } else if (password.value.length < 6) {
                showError(password, 'Password minimal 6 karakter');
                isValid = false;
            }

            if (isValid) {
                showLoading();
                
                // Send login request
                fetch('login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: 'action=login&email=' + encodeURIComponent(email.value) + '&password=' + encodeURIComponent(password.value)
                })
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    
                    if (data.success) {
                        showToast('Login berhasil!', 'success');
                        setTimeout(() => {
                            window.location.href = '../profile.php';
                        }, 1000);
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
