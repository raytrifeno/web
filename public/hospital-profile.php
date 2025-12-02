<?php
$pageTitle = "Profil Rumah Sakit";
include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-[500px] mt-20 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1662414185445-b9a05e26dba0?w=1920&q=80" 
             alt="Anahita Hospital" 
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 to-black/40"></div>
    </div>
    <div class="relative h-full container mx-auto px-4 lg:px-8 flex items-center">
        <div class="text-white max-w-2xl fade-in-up">
            <h1 class="text-4xl lg:text-6xl mb-6">Profil Anahita Hospital</h1>
            <p class="text-xl text-white/90 mb-8">
                Memberikan pelayanan kesehatan berkualitas dengan penuh kasih sayang sejak 1999
            </p>
            <div class="flex gap-4">
                <a href="doctors.php" class="bg-[#00c652] text-white px-8 py-3 rounded-lg hover:bg-[#00b349] transition-all btn-hover cursor-pointer">
                    Konsultasi Sekarang
                </a>
                <button type="button" class="border-2 border-white text-white px-8 py-3 rounded-lg hover:bg-white hover:text-gray-900 transition-all btn-hover cursor-pointer">
                    Hubungi Kami
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="container mx-auto px-4 lg:px-8 -mt-20 relative z-10">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $stats = [
            ['icon' => 'users', 'value' => '50+', 'label' => 'Dokter Spesialis'],
            ['icon' => 'building-2', 'value' => '200+', 'label' => 'Tempat Tidur'],
            ['icon' => 'heart', 'value' => '50,000+', 'label' => 'Pasien per Tahun'],
            ['icon' => 'award', 'value' => '25+', 'label' => 'Tahun Pengalaman']
        ];
        foreach ($stats as $index => $stat):
        ?>
            <div class="bg-white rounded-2xl shadow-xl p-6 text-center scale-in" style="animation-delay: <?= $index * 0.1 ?>s;">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-[#00c652]/10 rounded-full mb-4">
                    <i data-lucide="<?= $stat['icon'] ?>" class="w-8 h-8 text-[#00c652]"></i>
                </div>
                <p class="text-3xl text-[#00c652] mb-2"><?= $stat['value'] ?></p>
                <p class="text-gray-600"><?= $stat['label'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- About Section -->
<section class="container mx-auto px-4 lg:px-8 py-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="fade-in-left">
            <h2 class="text-3xl lg:text-4xl text-black mb-6">Tentang Anahita Hospital</h2>
            <p class="text-gray-600 text-lg mb-6">
                Anahita Hospital adalah rumah sakit modern yang didirikan pada tahun 1999 dengan komitmen untuk memberikan 
                pelayanan kesehatan terbaik bagi masyarakat Indonesia. Dengan lebih dari 25 tahun pengalaman, kami telah 
                melayani lebih dari 50,000 pasien setiap tahunnya.
            </p>
            <p class="text-gray-600 text-lg mb-6">
                Didukung oleh tim medis profesional yang terdiri dari 50+ dokter spesialis dan tenaga kesehatan berpengalaman, 
                kami menyediakan layanan kesehatan komprehensif dengan teknologi medis terkini.
            </p>
            <div class="space-y-3">
                <?php
                $features = [
                    'Terakreditasi Nasional & Internasional',
                    'Teknologi Medis Terkini',
                    'Tim Medis Profesional',
                    'Layanan 24/7'
                ];
                foreach ($features as $feature):
                ?>
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle-2" class="w-6 h-6 text-[#00c652]"></i>
                        <span class="text-gray-700"><?= $feature ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

<div class="fade-in-right img-hover-zoom overflow-hidden rounded-2xl shadow-2xl">
    <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800&q=80" alt="Hospital Interior" class="w-full h-full object-cover">
</div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 class="text-3xl lg:text-4xl text-black mb-4">Nilai-Nilai Kami</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Komitmen kami untuk memberikan pelayanan terbaik
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            $values = [
                ['icon' => 'heart', 'title' => 'Kepedulian', 'desc' => 'Kami menempatkan kepedulian dan kenyamanan pasien sebagai prioritas utama dalam setiap layanan yang kami berikan.'],
                ['icon' => 'shield', 'title' => 'Integritas', 'desc' => 'Berkomitmen untuk memberikan pelayanan kesehatan dengan standar etika dan profesionalisme tertinggi.'],
                ['icon' => 'trending-up', 'title' => 'Inovasi', 'desc' => 'Terus berinovasi dengan teknologi medis terkini untuk memberikan perawatan terbaik bagi pasien.'],
                ['icon' => 'users', 'title' => 'Kolaborasi', 'desc' => 'Membangun kerjasama tim yang solid untuk memberikan pelayanan kesehatan yang komprehensif.']
            ];
            foreach ($values as $index => $value):
            ?>
                <div class="bg-white p-6 rounded-2xl shadow-lg card-hover fade-in-up" style="animation-delay: <?= $index * 0.1 ?>s;">
                    <div class="w-16 h-16 bg-[#00c652]/10 rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="<?= $value['icon'] ?>" class="w-8 h-8 text-[#00c652]"></i>
                    </div>
                    <h3 class="text-xl text-black mb-3"><?= $value['title'] ?></h3>
                    <p class="text-gray-600"><?= $value['desc'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Awards Section -->
<section class="container mx-auto px-4 lg:px-8 py-20">
    <div class="text-center mb-16 fade-in-up">
        <h2 class="text-3xl lg:text-4xl text-black mb-4">Penghargaan & Sertifikasi</h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
            Dedikasi kami telah diakui melalui berbagai penghargaan
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php
        $awards = [
            ['year' => '2024', 'title' => 'Hospital Excellence Award', 'desc' => 'Penghargaan untuk layanan kesehatan terbaik di Indonesia'],
            ['year' => '2023', 'title' => 'Best Patient Care', 'desc' => 'Penghargaan untuk kepuasan dan perawatan pasien terbaik'],
            ['year' => '2022', 'title' => 'Innovation in Healthcare', 'desc' => 'Penghargaan untuk inovasi dalam teknologi medis'],
            ['year' => '2021', 'title' => 'Green Hospital Certification', 'desc' => 'Sertifikasi rumah sakit ramah lingkungan']
        ];
        foreach ($awards as $index => $award):
        ?>
            <div class="bg-gradient-to-br from-[#00c652]/10 to-[#00b349]/10 p-6 rounded-2xl border-2 border-[#00c652]/20 card-hover fade-in-up" style="animation-delay: <?= $index * 0.1 ?>s;">
                <div class="text-[#00c652] text-2xl mb-3"><?= $award['year'] ?></div>
                <h3 class="text-lg text-black mb-2"><?= $award['title'] ?></h3>
                <p class="text-gray-600 text-sm"><?= $award['desc'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Timeline Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center mb-16 fade-in-up">
            <h2 class="text-3xl lg:text-4xl text-black mb-4">Perjalanan Kami</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Sejarah perkembangan Anahita Hospital
            </p>
        </div>

        <div class="max-w-4xl mx-auto">
            <?php
            $timeline = [
                ['year' => '1999', 'event' => 'Anahita Hospital didirikan dengan 50 tempat tidur'],
                ['year' => '2005', 'event' => 'Ekspansi gedung baru dan penambahan fasilitas ICU'],
                ['year' => '2010', 'event' => 'Terakreditasi nasional dan internasional'],
                ['year' => '2015', 'event' => 'Pembukaan pusat jantung dan kanker terpadu'],
                ['year' => '2020', 'event' => 'Implementasi sistem rekam medis elektronik'],
                ['year' => '2024', 'event' => 'Menjadi rumah sakit rujukan regional']
            ];
            foreach ($timeline as $index => $item):
            ?>
                <div class="flex gap-6 mb-8 fade-in-left" style="animation-delay: <?= $index * 0.1 ?>s;">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-[#00c652] rounded-full flex items-center justify-center text-white font-bold">
                            <?= substr($item['year'], 2) ?>
                        </div>
                    </div>
                    <div class="flex-1 bg-white p-6 rounded-xl shadow-lg">
                        <div class="text-[#00c652] font-semibold mb-2"><?= $item['year'] ?></div>
                        <p class="text-gray-700"><?= $item['event'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="container mx-auto px-4 lg:px-8 py-20">
    <div class="relative bg-[url('../assets/hero-bg.png')] bg-cover bg-center bg-no-repeat rounded-3xl p-12 text-center text-white">
        <div class="absolute inset-0 bg-black/60 rounded-3xl"></div>
        <div class="relative z-10">
            <h2 class="text-3xl lg:text-4xl mb-4">Siap untuk Memulai Perjalanan Kesehatan Anda?</h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Tim kami siap melayani Anda dengan sepenuh hati. Hubungi kami untuk informasi lebih lanjut.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="schedule.php"
                    class="bg-white text-[#00c652] px-8 py-4 rounded-lg hover:bg-gray-100 transition-all shadow-lg cursor-pointer">
                    Buat Janji Temu
                </a>
                <a href="tel:+6283155921792"
                    class="border-2 border-white text-white px-8 py-4 rounded-lg hover:bg-white hover:text-[#00c652] transition-all cursor-pointer">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
