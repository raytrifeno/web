<?php
$pageTitle = "Beranda";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-[500px] sm:h-[600px] lg:h-[700px] overflow-hidden mt-16 lg:mt-20">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0">
        <img src="assets/hero-bg.png" 
             alt="Anahita Hospital Building" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/60"></div>
    </div>

    <!-- Content -->
    <div class="relative container mx-auto px-4 lg:px-8 h-full flex flex-col justify-center">
        <div class="max-w-3xl fade-in-up -mt-16 sm:-mt-20 lg:-mt-24">
            <h1 class="text-white text-3xl sm:text-4xl lg:text-6xl font-bold mb-4 lg:mb-6 fade-in-left leading-tight" style="animation-delay: 0.2s;">
                Layanan Kesehatan Terpercaya untuk Keluarga Anda
            </h1>
            
            <p class="text-white/90 text-base sm:text-lg lg:text-2xl mb-6 lg:mb-8 fade-in-left" style="animation-delay: 0.4s;">
                Komitmen kami memberikan perawatan berkualitas tinggi dengan teknologi medis terkini
            </p>

            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 fade-in-up" style="animation-delay: 0.6s;">
                <a href="public/schedule.php"><button class="bg-[#00c652] text-white px-6 sm:px-8 py-3 sm:py-4 rounded-lg flex items-center justify-center gap-2 hover:bg-[#00b349] transition-all btn-hover shadow-lg cursor-pointer text-sm sm:text-base">
                    Buat Janji Temu
                    <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                </button></a>
                <button class="bg-white/10 backdrop-blur-sm text-white px-6 sm:px-8 py-3 sm:py-4 rounded-lg border-2 border-white hover:bg-white/20 transition-all btn-hover cursor-pointer text-sm sm:text-base">
                    Layanan Darurat
                </button>
            </div>
        </div>

                                                                                                                                                        <!-- Stats -->
                                                                                                                                                        <div class="absolute bottom-4 sm:bottom-8 left-4 right-4 lg:left-8 lg:right-8 fade-in-up" style="animation-delay: 0.8s;">
                                                                                                                                                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-10 bg-white/10 backdrop-blur-md rounded-lg sm:rounded-2xl p-2 sm:p-6 border border-white/20">
                <div class="text-center scale-in" style="animation-delay: 1s;">
                    <div class="text-white text-xl sm:text-2xl lg:text-4xl font-bold mb-1">50+</div>
                    <div class="text-white/80 text-xs sm:text-sm">Dokter Profesional</div>
                </div>
                <div class="text-center scale-in" style="animation-delay: 1.1s;">
                    <div class="text-white text-xl sm:text-2xl lg:text-4xl font-bold mb-1">10k+</div>
                    <div class="text-white/80 text-xs sm:text-sm">Pasien Puas</div>
                </div>
                <div class="text-center scale-in" style="animation-delay: 1.2s;">
                    <div class="text-white text-xl sm:text-2xl lg:text-4xl font-bold mb-1">24/7</div>
                    <div class="text-white/80 text-xs sm:text-sm">Layanan Darurat</div>
                </div>
                <div class="text-center scale-in" style="animation-delay: 1.3s;">
                    <div class="text-white text-xl sm:text-2xl lg:text-4xl font-bold mb-1">15+</div>
                    <div class="text-white/80 text-xs sm:text-sm">Tahun Pengalaman</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12 sm:mb-16 fade-in-up">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-black mb-3 sm:mb-4">Layanan Kami</h2>
            <p class="text-base sm:text-lg lg:text-xl text-gray-600 max-w-3xl mx-auto px-4">
                Beragam layanan kesehatan yang mudah diakses untuk memenuhi kebutuhan Anda
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
            <!-- Service Card 1 -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-sm hover:shadow-2xl transition-all duration-300 group card-hover fade-in-up" style="animation-delay: 0.2s;">
                <div class="bg-[#00c652] rounded-xl w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center mb-4 sm:mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all">
                    <i data-lucide="user-search" class="w-8 h-8 sm:w-10 sm:h-10 text-white"></i>
                </div>
                
                <h3 class="text-xl sm:text-2xl font-bold text-black mb-3 sm:mb-4">Cari Dokter</h3>
                <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6">Temukan dokter spesialis terbaik sesuai kebutuhan kesehatan Anda dengan mudah dan cepat</p>
                
                <button class="flex items-center gap-2 text-[#00c652] group-hover:gap-4 transition-all cursor-pointer text-sm sm:text-base">
                    <span>Selengkapnya</span>
                    <div class="bg-gray-200 group-hover:bg-[#00c652] rounded-full p-1.5 sm:p-2 transition-colors">
                        <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5 text-black group-hover:text-white"></i>
                    </div>
                </button>
            </div>

            <!-- Service Card 2 -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-sm hover:shadow-2xl transition-all duration-300 group card-hover fade-in-up" style="animation-delay: 0.2s;">
                <div class="bg-[#00c652] rounded-xl w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center mb-4 sm:mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all">
                    <i data-lucide="calendar-clock" class="w-8 h-8 sm:w-10 sm:h-10 text-white"></i>
                </div>
                
                <h3 class="text-xl sm:text-2xl font-bold text-black mb-3 sm:mb-4">Jadwal Dokter</h3>
                <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6">Lihat jadwal praktik dokter dan buat janji temu dengan sistem online yang praktis</p>
                
                <button class="flex items-center gap-2 text-[#00c652] group-hover:gap-4 transition-all cursor-pointer text-sm sm:text-base">
                    <span>Selengkapnya</span>
                    <div class="bg-gray-200 group-hover:bg-[#00c652] rounded-full p-1.5 sm:p-2 transition-colors">
                        <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5 text-black group-hover:text-white"></i>
                    </div>
                </button>
            </div>

            <!-- Service Card 3 -->
            <div class="bg-white rounded-xl sm:rounded-2xl p-6 sm:p-8 border border-gray-200 shadow-sm hover:shadow-2xl transition-all duration-300 group card-hover fade-in-up sm:col-span-2 lg:col-span-1" style="animation-delay: 0.3s;">
                <div class="bg-[#00c652] rounded-xl w-16 h-16 sm:w-20 sm:h-20 flex items-center justify-center mb-4 sm:mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all">
                    <i data-lucide="pill" class="w-8 h-8 sm:w-10 sm:h-10 text-white"></i>
                </div>
                
                <h3 class="text-xl sm:text-2xl font-bold text-black mb-3 sm:mb-4">Layanan Apotek</h3>
                <p class="text-sm sm:text-base text-gray-600 mb-4 sm:mb-6">Pesan obat online dan dapatkan konsultasi farmasi dari apoteker profesional kami</p>
                
                <button class="flex items-center gap-2 text-[#00c652] group-hover:gap-4 transition-all cursor-pointer text-sm sm:text-base">
                    <span>Selengkapnya</span>
                    <div class="bg-gray-200 group-hover:bg-[#00c652] rounded-full p-1.5 sm:p-2 transition-colors">
                        <i data-lucide="arrow-right" class="w-4 h-4 sm:w-5 sm:h-5 text-black group-hover:text-white"></i>
                    </div>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-pink-100 to-pink-50">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12 sm:mb-16 fade-in-up">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-black mb-3 sm:mb-4">Tentang Kami</h2>
            <p class="text-base sm:text-lg lg:text-xl text-gray-700 max-w-3xl mx-auto px-4">
                Kami menyediakan layanan kesehatan yang modern, aman, dan terpercaya
            </p>
        </div>

        <!-- About Item 1 -->
        <div class="flex flex-col lg:flex-row gap-6 sm:gap-8 lg:gap-12 items-center mb-12 sm:mb-16 fade-in-up">
            <div class="w-full lg:w-1/2 overflow-hidden rounded-xl sm:rounded-2xl shadow-2xl img-hover-zoom">
                <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800&q=80" 
                     alt="Fasilitas & Infrastruktur" 
                     class="w-full h-[250px] sm:h-[300px] lg:h-[400px] object-cover">
            </div>

            <div class="w-full lg:w-1/2">
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-black mb-3 sm:mb-4">Fasilitas & Infrastruktur</h3>
                <p class="text-base sm:text-lg text-gray-700 leading-relaxed">
                    Kami menyediakan fasilitas medis dengan standar internasional yang dilengkapi dengan teknologi terkini untuk memastikan diagnosis yang akurat dan perawatan yang efektif bagi setiap pasien.
                </p>
            </div>
        </div>

        <!-- About Item 2 -->
        <div class="flex flex-col lg:flex-row-reverse gap-6 sm:gap-8 lg:gap-12 items-center mb-12 sm:mb-16 fade-in-up">
            <div class="w-full lg:w-1/2 overflow-hidden rounded-xl sm:rounded-2xl shadow-2xl img-hover-zoom">
                <img src="https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?w=800&q=80" 
                     alt="Dokter Terbaik dan Berpengalaman" 
                     class="w-full h-[250px] sm:h-[300px] lg:h-[400px] object-cover">
            </div>

            <div class="w-full lg:w-1/2">
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-black mb-3 sm:mb-4">Dokter Terbaik dan Berpengalaman</h3>
                <p class="text-base sm:text-lg text-gray-700 leading-relaxed">
                    Tim dokter kami terdiri dari para ahli medis yang berpengalaman dan berkomitmen untuk memberikan pelayanan kesehatan terbaik dengan pendekatan yang humanis dan profesional.
                </p>
            </div>
        </div>

        <!-- About Item 3 -->
        <div class="flex flex-col lg:flex-row gap-6 sm:gap-8 lg:gap-12 items-center mb-12 sm:mb-16 fade-in-up">
            <div class="w-full lg:w-1/2 overflow-hidden rounded-xl sm:rounded-2xl shadow-2xl img-hover-zoom">
                <img src="https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800&q=80" 
                     alt="Obat & Apotek" 
                     class="w-full h-[250px] sm:h-[300px] lg:h-[400px] object-cover">
            </div>

            <div class="w-full lg:w-1/2">
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-black mb-3 sm:mb-4">Obat & Apotek</h3>
                <p class="text-base sm:text-lg text-gray-700 leading-relaxed">
                    Apotek kami menyediakan obat-obatan berkualitas dengan harga terjangkau. Dilayani oleh apoteker profesional yang siap memberikan konsultasi mengenai penggunaan obat yang tepat.
                </p>
            </div>
        </div>

        <!-- Benefits -->
        <div class="mt-12 sm:mt-16 bg-white rounded-xl sm:rounded-2xl p-6 sm:p-8 lg:p-12 shadow-xl fade-in-up">
            <h3 class="text-2xl sm:text-3xl font-bold text-black mb-6 sm:mb-8 text-center">Mengapa Memilih Kami?</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                <?php
                $benefits = [
                    'Dokter spesialis berpengalaman',
                    'Fasilitas medis modern',
                    'Layanan 24/7',
                    'Harga terjangkau',
                    'Lokasi strategis',
                    'Asuransi kesehatan diterima'
                ];
                foreach ($benefits as $index => $benefit) {
                    echo '<div class="flex items-center gap-3 fade-in-left" style="animation-delay: ' . ($index * 0.1) . 's;">';
                    echo '<i data-lucide="check-circle-2" class="w-5 h-5 sm:w-6 sm:h-6 text-[#00c652] flex-shrink-0"></i>';
                    echo '<span class="text-base sm:text-lg text-gray-700">' . $benefit . '</span>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section class="py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-gray-100 to-gray-50">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-12 sm:mb-16 fade-in-up">
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-black mb-3 sm:mb-4">Fasilitas</h2>
            <p class="text-base sm:text-lg lg:text-xl text-gray-600 max-w-3xl mx-auto px-4">
                Fasilitas medis lengkap untuk mendukung diagnosis dan perawatan yang optimal
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-12">
            <?php
            $facilities = [
                ['title' => 'Ruang IGD 24/7', 'desc' => 'Layanan gawat darurat yang siap melayani Anda kapan saja dengan tim medis profesional', 'img' => 'https://images.unsplash.com/photo-1504813184591-01572f98c85f?w=600&q=80'],
                ['title' => 'Ruang Operasi Modern', 'desc' => 'Ruang operasi dengan peralatan canggih dan steril untuk berbagai jenis prosedur medis', 'img' => 'https://images.unsplash.com/photo-1551190822-a9333d879b1f?w=600&q=80'],
                ['title' => 'Laboratorium Lengkap', 'desc' => 'Fasilitas laboratorium dengan teknologi terkini untuk pemeriksaan yang akurat', 'img' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074?w=600&q=80'],
                ['title' => 'Ruang Perawatan VIP', 'desc' => 'Ruang perawatan nyaman dengan fasilitas lengkap untuk kenyamanan pasien', 'img' => 'https://images.unsplash.com/photo-1512678080530-7760d81faba6?w=600&q=80'],
                ['title' => 'Radiologi & Imaging', 'desc' => 'Layanan radiologi lengkap dengan MRI, CT Scan, dan X-Ray terbaru', 'img' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?w=600&q=80'],
                ['title' => 'Farmasi & Apotek', 'desc' => 'Apotek lengkap dengan obat-obatan berkualitas dan pelayanan konsultasi farmasi', 'img' => 'https://images.unsplash.com/photo-1631549916768-4119b2e5f926?w=600&q=80'],
                ['title' => 'Klinik Spesialis', 'desc' => 'Berbagai klinik spesialis dengan dokter ahli di bidangnya masing-masing', 'img' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=600&q=80'],
                ['title' => 'Fisioterapi', 'desc' => 'Layanan fisioterapi dengan terapis berpengalaman dan peralatan modern', 'img' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=600&q=80']
            ];

            foreach ($facilities as $index => $facility) {
                echo '<div class="bg-white rounded-xl sm:rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group flex flex-col scale-in" style="animation-delay: ' . ($index * 0.1) . 's;">';
                echo '<div class="relative h-48 sm:h-56 lg:h-64 overflow-hidden img-hover-zoom">';
                echo '<img src="' . $facility['img'] . '" alt="' . $facility['title'] . '" class="w-full h-48 sm:h-56 lg:h-64 object-cover">';
                echo '<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>';
                echo '</div>';
                echo '<div class="p-4 sm:p-6 flex flex-col flex-1">';
                echo '<h3 class="text-lg sm:text-xl font-bold text-black mb-2">' . $facility['title'] . '</h3>';
                echo '<p class="text-gray-600 text-sm mb-4 flex-1">' . $facility['desc'] . '</p>';
                echo '<button class="w-full bg-[#3395CD] text-white py-2.5 sm:py-3 rounded-xl hover:bg-[#2b7ab8] cursor-pointer transition-all btn-hover text-sm sm:text-base">Selengkapnya</button>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
// Show database initialization toast if needed
document.addEventListener('DOMContentLoaded', function() {
    <?php
    if (isset($_SESSION['db_init_success'])) {
        echo "showToast('" . addslashes($_SESSION['db_init_message']) . "', 'success');";
        unset($_SESSION['db_init_success']);
        unset($_SESSION['db_init_message']);
    } elseif (isset($_SESSION['db_init_error'])) {
        echo "showToast('" . addslashes($_SESSION['db_init_message']) . "', 'error');";
        unset($_SESSION['db_init_error']);
        unset($_SESSION['db_init_message']);
    }
    ?>
});
</script>
