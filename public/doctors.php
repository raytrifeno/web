<?php
$pageTitle = "Dokter Kami";
include '../includes/header.php';
require_once '../config/db.php';

// Get all doctors with their specializations
$sql = "SELECT 
            d.id,
            d.name,
            s.name as specialty,
            d.image,
            d.experience,
            d.availability,
            d.location,
            d.phone,
            d.email,
            d.about
        FROM doctors d
        LEFT JOIN specializations s ON d.specialization_id = s.id
        WHERE d.is_active = 1
        ORDER BY d.name";

$doctorsData = ambilData($sql);
    $doctors = [];
    
    foreach ($doctorsData as $row) {
        // Ambil data pendidikan dokter
        $education = ambilData("SELECT institution FROM doctor_education WHERE doctor_id = '{$row['id']}' ORDER BY display_order");
        $educationList = [];
        foreach ($education as $edu) {
            $educationList[] = $edu['institution'];
        }
        
        // Sesuaikan path image untuk folder public
        $foto_dokter = $row['image'];
        if (!empty($foto_dokter)) {
            if (strpos($foto_dokter, 'uploads/doctors/') === 0) {
                // File upload lokal, tambah ../ untuk public directory
                $image_path = '../' . $foto_dokter;
            } elseif (strpos($foto_dokter, 'http') === 0) {
                // URL eksternal atau avatar URL
                $image_path = $foto_dokter;
            } else {
                // Fallback path
                $image_path = $foto_dokter;
            }
        } else {
            $image_path = '';
        }


        
        // Ambil jadwal dokter dari database
        $schedules = ambilData("SELECT day_of_week, TIME_FORMAT(time_slot, '%H:%i') as time_slot 
                               FROM doctor_schedules 
                               WHERE doctor_id = '{$row['id']}' AND is_available = 1 
                               ORDER BY FIELD(day_of_week, 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'), time_slot");
        
        $scheduleList = [];
        $dayNames = [
            'monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 
            'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu'
        ];
        
        // Hitung ketersediaan berdasarkan jadwal aktual
        $availableDays = [];
        foreach ($schedules as $schedule) {
            $dayName = $dayNames[$schedule['day_of_week']] ?? $schedule['day_of_week'];
            $scheduleList[] = $dayName . ' ' . $schedule['time_slot'];
            
            // Tambahkan hari ke daftar ketersediaan jika belum ada
            if (!in_array($dayName, $availableDays)) {
                $availableDays[] = $dayName;
            }
        }
        
        // Buat string ketersediaan berdasarkan hari aktual
        $calculatedAvailability = '';
        if (count($availableDays) > 0) {
            if (count($availableDays) == 1) {
                $calculatedAvailability = $availableDays[0];
            } else if (count($availableDays) == 2) {
                $calculatedAvailability = implode(' - ', $availableDays);
            } else {
                $calculatedAvailability = $availableDays[0] . ' - ' . end($availableDays);
            }
        } else {
            $calculatedAvailability = 'Tidak ada jadwal';
        }
        
        // Build doctor array
        $doctors[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'specialty' => $row['specialty'],
            'image' => $image_path, // Gunakan path yang sudah disesuaikan
            'experience' => $row['experience'],
            'availability' => $calculatedAvailability, // Gunakan ketersediaan yang dihitung
            'location' => $row['location'],
            'phone' => $row['phone'],
            'email' => $row['email'],
            'about' => $row['about'],
            'education' => $educationList,
            'schedules' => $scheduleList
        ];
    }
    
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#00c652] to-[#00b349] text-white py-16 mt-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center max-w-3xl mx-auto fade-in-up">
            <h1 class="text-4xl lg:text-5xl mb-4">Pilih Dokter Terbaik Anda</h1>
            <p class="text-xl text-white/90">
                Konsultasi dengan dokter spesialis berpengalaman dan terpercaya
            </p>
        </div>
    </div>
</section>

<!-- Doctors Grid -->
<section class="container mx-auto px-4 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="doctorsGrid">
        <?php foreach ($doctors as $index => $doctor): ?>
            <div class="doctor-card bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all card-hover fade-in-up" 
                 style="animation-delay: <?= $index * 0.1 ?>s;">
                <!-- Doctor Image -->
                <div class="relative h-64 overflow-hidden img-hover-zoom">
                    <img src="<?= $doctor['image'] ?>" alt="<?= $doctor['name'] ?>" class="w-full h-full object-cover">
                </div>

                <!-- Doctor Info -->
                <div class="p-6">
                    <h3 class="text-xl text-black mb-1"><?= $doctor['name'] ?></h3>
                    <p class="text-[#00c652] mb-3"><?= $doctor['specialty'] ?></p>

                    <div class="space-y-2 mb-4">
                        <div class="flex items-center gap-2 text-gray-600 text-sm">
                            <i data-lucide="award" class="w-4 h-4"></i>
                            <span><?= $doctor['experience'] ?> tahun pengalaman</span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm">
                            <i data-lucide="clock" class="w-4 h-4"></i>
                            <span><?= $doctor['availability'] ?></span>
                        </div>
                        <div class="flex items-center gap-2 text-gray-600 text-sm">
                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                            <span><?= $doctor['location'] ?></span>
                        </div>
                    </div>

                    <button onclick='openDoctorModal(<?= json_encode($doctor) ?>)'
                            class="w-full bg-[#00c652] text-white py-3 rounded-lg hover:bg-[#00b349] transition-all btn-hover mt-4 cursor-pointer">
                        Lihat Detail
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Doctor Detail Modal -->
<div id="doctorModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4 modal-backdrop">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white border-b border-gray-200 p-6 flex items-center justify-between">
            <h2 class="text-2xl text-black">Detail Dokter</h2>
            <button onclick="closeModal('doctorModal')" class="p-2 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <!-- Modal Content -->
        <div class="p-6" id="modalContent">
            <!-- Content will be injected by JavaScript -->
        </div>
    </div>
</div>

<script>
// Open doctor modal
function openDoctorModal(doctor) {
    const modal = document.getElementById('doctorModal');
    const content = document.getElementById('modalContent');
    
    content.innerHTML = `
        <!-- Doctor Profile -->
        <div class="flex gap-6 mb-6 pb-6 border-b border-gray-200">
            <div class="w-32 h-32 rounded-xl overflow-hidden flex-shrink-0">
                <img src="${doctor.image}" alt="${doctor.name}" class="w-full h-full object-cover">
            </div>
            <div class="flex-1">
                <h3 class="text-2xl text-black mb-1">${doctor.name}</h3>
                <p class="text-[#00c652] mb-3">${doctor.specialty}</p>
                <div class="flex items-center gap-2 text-gray-600">
                    <i data-lucide="award" class="w-4 h-4"></i>
                    <span>${doctor.experience} tahun pengalaman</span>
                </div>
            </div>
        </div>

        <!-- About -->
        <div class="mb-6">
            <h4 class="text-lg mb-2">Tentang Dokter</h4>
            <p class="text-gray-600">${doctor.about}</p>
        </div>

        <!-- Education -->
        <div class="mb-6">
            <h4 class="text-lg mb-2">Pendidikan</h4>
            <ul class="space-y-2">
                ${doctor.education.map(edu => `
                    <li class="flex items-start gap-2 text-gray-600">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-[#00c652] mt-0.5 flex-shrink-0"></i>
                        <span>${edu}</span>
                    </li>
                `).join('')}
            </ul>
        </div>



        <!-- Contact & Location -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 p-4 bg-gray-50 rounded-xl">
            <div class="flex items-center gap-3">
                <i data-lucide="map-pin" class="w-5 h-5 text-[#00c652]"></i>
                <div>
                    <p class="text-sm text-gray-500">Lokasi</p>
                    <p class="text-gray-700">${doctor.location}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <i data-lucide="calendar-days" class="w-5 h-5 text-[#00c652]"></i>
                <div>
                    <p class="text-sm text-gray-500">Ketersediaan</p>
                    <p class="text-gray-700">${doctor.availability}</p>
                </div>
            </div>
            ${doctor.phone ? `
            <div class="flex items-center gap-3">
                <i data-lucide="phone" class="w-5 h-5 text-[#00c652]"></i>
                <div>
                    <p class="text-sm text-gray-500">Telepon</p>
                    <p class="text-gray-700"><a href="tel:${doctor.phone}" class="hover:text-[#00c652]">${doctor.phone}</a></p>
                </div>
            </div>
            ` : ''}
            ${doctor.email ? `
            <div class="flex items-center gap-3">
                <i data-lucide="mail" class="w-5 h-5 text-[#00c652]"></i>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="text-gray-700"><a href="mailto:${doctor.email}" class="hover:text-[#00c652] break-all">${doctor.email}</a></p>
                </div>
            </div>
            ` : ''}
        </div>
    `;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    lucide.createIcons();
}
</script>

<?php include '../includes/footer.php'; ?>
