<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPath = $_SERVER['PHP_SELF'];
$baseUrl = '';
if (strpos($currentPath, '/public/') !== false) {
    $baseUrl = '../';
} elseif (strpos($currentPath, '/auth/') !== false) {
    $baseUrl = '../';
} elseif (strpos($currentPath, '/admin/') !== false) {
    $baseUrl = '../';
}

$isLoggedIn = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'];
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
$userImage = '';
if ($isLoggedIn && isset($_SESSION['user_image'])) {
    $img = $_SESSION['user_image'];
    if ($img && $img !== 'default-avatar.png' && !empty($img)) {
        // Add cache busting timestamp
        $timestamp = time();
        $userImage = $baseUrl . 'uploads/users/' . $img . '?t=' . $timestamp;
    } else {
        $userImage = 'https://ui-avatars.com/api/?name=' . urlencode($userName) . '&size=40&background=00c652&color=fff';
    }
} else if ($isLoggedIn) {
    $userImage = 'https://ui-avatars.com/api/?name=' . urlencode($userName) . '&size=40&background=00c652&color=fff';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Anahita Hospital' : 'Anahita Hospital'; ?></title>
    <link rel="icon" type="image/png" href="<?= $baseUrl ?>assets/logo-alt.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/styles.css">
</head>
<body class="min-h-screen bg-white">
    <div id="scrollProgress" class="fixed top-0 left-0 right-0 h-1 bg-[#00c652] z-50 origin-left" style="transform: scaleX(0);"></div>
    <header id="mainHeader" class="fixed top-0 left-0 right-0 z-40 transition-all duration-300 bg-white">
        <nav class="container mx-auto px-4 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <!-- Logo -->
                <a href="<?= $baseUrl ?>index.php" class="flex items-center gap-3 hover:opacity-80 transition-opacity cursor-pointer">
                    <img src="<?= $baseUrl ?>assets/logo-alt.png" alt="Anahita Hospital" class="h-10 w-auto object-contain" onerror="this.style.display='none'">
                    <span class="text-xl lg:text-2xl text-[#222222]">Anahita Hospital</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center gap-8">
                    <div class="relative group">
                        <button class="flex items-center gap-1 hover:text-[#00c652] transition-colors cursor-pointer">
                            Layanan
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </button>
                        <div class="dropdown-menu absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="#" class="block px-4 py-2 hover:bg-[#00c652] hover:text-white transition-colors cursor-pointer">Konsultasi Online</a>
                            <a href="#" class="block px-4 py-2 hover:bg-[#00c652] hover:text-white transition-colors cursor-pointer">Cek Lab</a>
                            <a href="#" class="block px-4 py-2 hover:bg-[#00c652] hover:text-white transition-colors cursor-pointer">Rawat Inap</a>
                            <a href="#" class="block px-4 py-2 hover:bg-[#00c652] hover:text-white transition-colors cursor-pointer">Rawat Jalan</a>
                        </div>
                    </div>
                    <a href="<?= $baseUrl ?>public/doctors.php" class="hover:text-[#00c652] transition-colors cursor-pointer">Dokter</a>
                    <a href="<?= $baseUrl ?>public/schedule.php" class="hover:text-[#00c652] transition-colors cursor-pointer">Jadwal</a>
                    <a href="<?= $baseUrl ?>public/hospital-profile.php" class="hover:text-[#00c652] transition-colors cursor-pointer">Profil</a>
                    <?php if ($isLoggedIn): ?>
                    <div class="relative group">
                        <button class="flex items-center gap-2 hover:opacity-80 transition-all cursor-pointer">
                            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-[#00c652]">
                                <img src="<?= htmlspecialchars($userImage) ?>" alt="<?= htmlspecialchars($userName) ?>" class="w-full h-full object-cover">
                            </div>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600"></i>
                        </button>
                        <div class="dropdown-menu absolute top-full right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="font-semibold text-gray-800"><?= htmlspecialchars($userName) ?></p>
                                <p class="text-sm text-gray-500 truncate"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
                            </div>
                            <a href="<?= $baseUrl ?>profile.php#overview" class="block px-4 py-2 hover:bg-[#00c652] hover:text-white transition-colors cursor-pointer">Profil Saya</a>
                            <a href="<?= $baseUrl ?>profile.php#appointments" class="block px-4 py-2 hover:bg-[#00c652] hover:text-white transition-colors cursor-pointer">Janji Temu</a>
                            <a href="<?= $baseUrl ?>profile.php#settings" class="block px-4 py-2 hover:bg-[#00c652] hover:text-white transition-colors cursor-pointer">Pengaturan</a>
                            <hr class="my-2 border-gray-100">
                            <a href="<?= $baseUrl ?>auth/logout.php" class="block px-4 py-2 hover:bg-red-500 hover:text-white transition-colors text-red-600 rounded-b-lg cursor-pointer">Keluar</a>
                        </div>
                    </div>
                    <?php else: ?>
                    <a href="<?= $baseUrl ?>auth/login.php" class="bg-[#00c652] text-white px-6 py-2 rounded-lg hover:bg-[#00b349] transition-all hover:scale-105 cursor-pointer">Masuk</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="lg:hidden p-2 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">
                    <i data-lucide="menu" class="w-6 h-6 pointer-events-none"></i>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="lg:hidden bg-white border-t border-gray-200 hidden">
            <div class="container mx-auto px-4 py-4 space-y-4">
                <!-- Layanan Dropdown -->
                <div>
                    <button onclick="toggleMobileDropdown()" class="w-full flex items-center justify-between py-2 hover:text-[#00c652] transition-colors cursor-pointer">
                        <span>Layanan</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform pointer-events-none" id="mobileDropdownIcon"></i>
                    </button>
                    <div id="mobileDropdown" class="hidden pl-4 space-y-2 mt-2">
                        <a href="#" class="block py-2 text-gray-600 hover:text-[#00c652] transition-colors cursor-pointer">Konsultasi Online</a>
                        <a href="#" class="block py-2 text-gray-600 hover:text-[#00c652] transition-colors cursor-pointer">Cek Lab</a>
                        <a href="#" class="block py-2 text-gray-600 hover:text-[#00c652] transition-colors cursor-pointer">Rawat Inap</a>
                        <a href="#" class="block py-2 text-gray-600 hover:text-[#00c652] transition-colors cursor-pointer">Rawat Jalan</a>
                    </div>
                </div>
                <a href="<?= $baseUrl ?>public/doctors.php" class="block py-2 hover:text-[#00c652] transition-colors cursor-pointer">Dokter</a>
                <a href="<?= $baseUrl ?>public/schedule.php" class="block py-2 hover:text-[#00c652] transition-colors cursor-pointer">Jadwal</a>
                <a href="<?= $baseUrl ?>public/hospital-profile.php" class="block py-2 hover:text-[#00c652] transition-colors cursor-pointer">Profil</a>
                <?php if ($isLoggedIn): ?>
                <div class="border-t border-gray-200 pt-4 mt-4">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-[#00c652]">
                            <img src="<?= htmlspecialchars($userImage) ?>" alt="<?= htmlspecialchars($userName) ?>" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800"><?= htmlspecialchars($userName) ?></p>
                            <p class="text-sm text-gray-500"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
                        </div>
                    </div>
                    <a href="<?= $baseUrl ?>profile.php#overview" class="block py-2 hover:text-[#00c652] transition-colors cursor-pointer">Profil Saya</a>
                    <a href="<?= $baseUrl ?>profile.php#settings" class="block py-2 hover:text-[#00c652] transition-colors cursor-pointer">Pengaturan</a>
                </div>
                <?php else: ?>
                <a href="<?= $baseUrl ?>auth/login.php" class="w-full block text-center bg-[#00c652] text-white px-6 py-3 rounded-lg hover:bg-[#00b349] transition-colors cursor-pointer">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
