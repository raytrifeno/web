<!-- Mobile Menu Button -->
<button id="mobileSidebarToggle" class="fixed top-4 left-4 z-50 lg:hidden bg-[#2d4d52] text-white p-3 rounded-lg shadow-xl">
    <i data-lucide="menu" class="w-6 h-6"></i>
</button>

<!-- Overlay -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden lg:hidden"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed left-0 top-0 h-screen w-64 bg-[#2d4d52] text-white flex flex-col shadow-xl z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
    <!-- Logo -->
    <div class="p-6 border-b border-white/10 flex-shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#00c652] rounded-lg flex items-center justify-center flex-shrink-0">
                <i data-lucide="heart-pulse" class="w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold">Hospital</h1>
                <p class="text-xs text-gray-300">Admin Panel</p>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 overflow-y-auto scrollbar-thin scrollbar-thumb-white/20 scrollbar-track-transparent">
        <ul class="space-y-2">
            <li>
                <a href="dashboard.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors cursor-pointer <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-[#00c652]' : '' ?>">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 flex-shrink-0"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="doctors.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors cursor-pointer <?= basename($_SERVER['PHP_SELF']) == 'doctors.php' ? 'bg-[#00c652]' : '' ?>">
                    <i data-lucide="user-round-cog" class="w-5 h-5 flex-shrink-0"></i>
                    <span>Kelola Dokter</span>
                </a>
            </li>
            <li>
                <a href="schedules.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors cursor-pointer <?= basename($_SERVER['PHP_SELF']) == 'schedules.php' ? 'bg-[#00c652]' : '' ?>">
                    <i data-lucide="calendar-clock" class="w-5 h-5 flex-shrink-0"></i>
                    <span>Kelola Jadwal</span>
                </a>
            </li>
            <li>
                <a href="specializations.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors cursor-pointer <?= basename($_SERVER['PHP_SELF']) == 'specializations.php' ? 'bg-[#00c652]' : '' ?>">
                    <i data-lucide="stethoscope" class="w-5 h-5 flex-shrink-0"></i>
                    <span>Spesialisasi</span>
                </a>
            </li>
            <li>
                <a href="users.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors cursor-pointer <?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'bg-[#00c652]' : '' ?>">
                    <i data-lucide="users" class="w-5 h-5 flex-shrink-0"></i>
                    <span>Kelola Users</span>
                </a>
            </li>
        </ul>

        <!-- Settings Section (Separate) -->
        <div class="mt-4 pt-4 border-t border-white/20">
            <a href="settings.php" class="nav-link flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10 transition-colors cursor-pointer <?= basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-[#00c652]' : '' ?>">
                <i data-lucide="settings" class="w-5 h-5 flex-shrink-0"></i>
                <span>Pengaturan</span>
            </a>
        </div>
    </nav>

    <!-- User Info & Logout -->
    <div class="p-4 border-t border-white/10 flex-shrink-0 bg-[#2d4d52]">
        <div class="flex items-center gap-3 mb-3">
            <?php
            $admin_image = $_SESSION['admin_image'] ?? '';
            if (!empty($admin_image) && file_exists('../uploads/admins/' . $admin_image)):
            ?>
                <img src="../uploads/admins/<?= $admin_image ?>?t=<?= time() ?>" alt="Admin" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
            <?php else: ?>
                <div class="w-10 h-10 bg-[#00c652] rounded-full flex items-center justify-center flex-shrink-0">
                    <i data-lucide="user-round" class="w-5 h-5"></i>
                </div>
            <?php endif; ?>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate"><?= htmlspecialchars($_SESSION['admin_name']) ?></p>
                <p class="text-xs text-gray-300">Administrator</p>
            </div>
        </div>
        <a href="logout.php" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 transition-colors w-full justify-center cursor-pointer">
            <i data-lucide="log-out" class="w-4 h-4"></i>
            <span class="text-sm">Logout</span>
        </a>
    </div>
</aside>

<style>
    /* Custom scrollbar untuk sidebar */
    .scrollbar-thin::-webkit-scrollbar {
        width: 6px;
    }
    .scrollbar-thin::-webkit-scrollbar-track {
        background: transparent;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }
    .scrollbar-thin::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('mobileSidebarToggle');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    toggleBtn?.addEventListener('click', function() {
        if (sidebar.classList.contains('-translate-x-full')) {
            openSidebar();
        } else {
            closeSidebar();
        }
    });

    overlay?.addEventListener('click', closeSidebar);

    // Close sidebar when clicking nav links on mobile
    const navLinks = sidebar.querySelectorAll('a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth < 1024) {
                closeSidebar();
            }
        });
    });

    // Re-initialize lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>
