    <!-- Footer -->
    <footer class="bg-gradient-to-b from-[#2d4d52] to-[#1a2e33] text-white">
        <div class="container mx-auto px-4 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <!-- Brand -->
                <div class="fade-in-up">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="<?= $baseUrl ?>assets/logo-alt.png" alt="Anahita Hospital" class="h-10 w-auto object-contain" onerror="this.style.display='none'">
                        <span class="text-2xl">Anahita Hospital</span>
                    </div>
                    <p class="text-white/80 mb-6 leading-relaxed">
                        Memberikan layanan kesehatan terbaik dengan teknologi modern dan tenaga medis profesional untuk kesejahteraan Anda.
                    </p>
                    
                    <!-- Social Media -->
                    <div class="flex gap-3">
                        <a href="#" class="bg-white/10 hover:bg-[#00c652] p-2 rounded-lg transition-all hover:scale-110 cursor-pointer" aria-label="Facebook">
                            <i data-lucide="facebook" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="bg-white/10 hover:bg-[#00c652] p-2 rounded-lg transition-all hover:scale-110 cursor-pointer" aria-label="Twitter">
                            <i data-lucide="twitter" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="bg-white/10 hover:bg-[#00c652] p-2 rounded-lg transition-all hover:scale-110 cursor-pointer" aria-label="Instagram">
                            <i data-lucide="instagram" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="bg-white/10 hover:bg-[#00c652] p-2 rounded-lg transition-all hover:scale-110 cursor-pointer" aria-label="LinkedIn">
                            <i data-lucide="linkedin" class="w-5 h-5"></i>
                        </a>
                        <a href="#" class="bg-white/10 hover:bg-[#00c652] p-2 rounded-lg transition-all hover:scale-110 cursor-pointer" aria-label="YouTube">
                            <i data-lucide="youtube" class="w-5 h-5"></i>
                        </a>
                    </div>
                </div>

                <!-- Layanan -->
                <div class="fade-in-up" style="animation-delay: 0.1s;">
                    <h3 class="text-xl mb-6">Layanan</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Konsultasi Langsung</a></li>
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Apotik Online</a></li>
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Artikel Medis</a></li>
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Cek Laboratorium</a></li>
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Rawat Inap</a></li>
                    </ul>
                </div>

                <!-- Dukungan -->
                <div class="fade-in-up" style="animation-delay: 0.2s;">
                    <h3 class="text-xl mb-6">Dukungan</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Partnership</a></li>
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Dokumentasi</a></li>
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Panduan</a></li>
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">FAQ</a></li>
                        <li><a href="#" class="text-white/80 hover:text-[#00c652] transition-all inline-block hover:translate-x-2 cursor-pointer">Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="fade-in-up" style="animation-delay: 0.3s;">
                    <h3 class="text-xl mb-6">Langganan</h3>
                    <p class="text-white/80 mb-4">
                        Dapatkan informasi kesehatan dan berita terbaru dari kami
                    </p>
                    
                    <form id="newsletterForm" class="relative">
                        <input type="email" id="newsletterEmail" placeholder="Alamat Email" required
                            class="w-full bg-white/10 border border-white/20 rounded-lg px-4 py-3 pr-12 text-white placeholder:text-white/60 focus:outline-none focus:ring-2 focus:ring-[#00c652] transition-all">
                        <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 bg-[#00c652] hover:bg-[#00b349] p-2 rounded-lg transition-all hover:scale-110 cursor-pointer">
                            <i data-lucide="send" class="w-5 h-5"></i>
                        </button>
                    </form>
                    
                    <p id="newsletterMessage" class="text-[#00c652] mt-2 hidden">
                        Terima kasih telah berlangganan!
                    </p>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-white/20 pt-8 flex flex-col lg:flex-row justify-between items-center gap-4">
                <p class="text-white/60 text-center lg:text-left">
                    © 2025 Anahita Hospital - All Rights Reserved
                </p>
                <p class="text-white/60 text-center lg:text-right">
                    Designed and Developed by <span class="underline">Anak Bunda</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    
    <!-- Main JavaScript -->
    <script src="<?= $baseUrl ?>assets/js/main.js"></script>
</body>
</html>
