<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    header('Location: dashboard.php');
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../config/db.php';
    
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $fullName = trim($_POST['full_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($username) || empty($email) || empty($fullName) || empty($password)) {
        $error = 'Semua field harus diisi';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password tidak cocok';
    } else {
        // Bersihkan input untuk keamanan
        $username = bersihkanInput($username);
        $email = bersihkanInput($email);
        $fullName = bersihkanInput($fullName);
        
        // Check if username exists
        $checkUserQuery = "SELECT id FROM admins WHERE username = '$username'";
        $userResult = ambilData($checkUserQuery);
        
        if (!empty($userResult)) {
            $error = 'Username sudah digunakan';
        } else {
            // Check if email exists
            $checkEmailQuery = "SELECT id FROM admins WHERE email = '$email'";
            $emailResult = ambilData($checkEmailQuery);
            
            if (!empty($emailResult)) {
                $error = 'Email sudah terdaftar';
            } else {
                // Insert new admin
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insertQuery = "INSERT INTO admins (username, email, password, full_name, role, is_active) 
                               VALUES ('$username', '$email', '$hashedPassword', '$fullName', 'admin', 1)";
                
                if (jalankanQuery($insertQuery)) {
                    $success = 'Registrasi berhasil! Silakan login.';
                } else {
                    $error = 'Terjadi kesalahan saat mendaftar';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin - Hospital</title>
    <link rel="icon" type="image/png" href="../assets/logo-alt.png">    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-gray-100">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-full mb-4">
                    <i data-lucide="user-plus" class="w-8 h-8 text-white"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Registrasi Admin</h1>
                <p class="text-gray-600">Hospital Management System</p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 border-2 border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-start gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-50 border-2 border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-start gap-3">
                    <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i data-lucide="user" class="w-4 h-4 inline mr-2"></i>Username
                    </label>
                    <input type="text" name="username" required 
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-colors"
                           placeholder="Masukkan username">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i data-lucide="mail" class="w-4 h-4 inline mr-2"></i>Email
                    </label>
                    <input type="email" name="email" required 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-colors"
                           placeholder="admin@hospital.com">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i data-lucide="user-check" class="w-4 h-4 inline mr-2"></i>Nama Lengkap
                    </label>
                    <input type="text" name="full_name" required 
                           value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-colors"
                           placeholder="Nama lengkap Anda">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i data-lucide="lock" class="w-4 h-4 inline mr-2"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required minlength="6"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-colors"
                               placeholder="Minimal 6 karakter">
                        <button type="button" onclick="togglePassword('password')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        <i data-lucide="lock" class="w-4 h-4 inline mr-2"></i>Konfirmasi Password
                    </label>
                    <div class="relative">
                        <input type="password" id="confirm_password" name="confirm_password" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:outline-none transition-colors"
                               placeholder="Ketik ulang password">
                        <button type="button" onclick="togglePassword('confirm_password')" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-all shadow-lg hover:shadow-xl font-medium cursor-pointer">
                    <i data-lucide="user-plus" class="w-5 h-5 inline mr-2"></i>Daftar Sekarang
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Sudah punya akun? 
                    <a href="login.php" class="text-blue-600 hover:text-blue-700 font-medium cursor-pointer">Login di sini</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
