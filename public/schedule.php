<?php
$pageTitle = "Jadwal Konsultasi";
include '../includes/header.php';
require_once '../config/db.php';

// Get current day of week in English (lowercase)
$currentDayOfWeek = strtolower(date('l'));

// Get all specializations for filter dengan mysqli
$specQuery = "SELECT id, code, name FROM specializations WHERE is_active = 1 ORDER BY name";
$specializations = ambilData($specQuery);
$specialists = [['id' => 'all', 'name' => 'Semua Spesialisasi']];
foreach ($specializations as $spec) {
    $specialists[] = ['id' => $spec['code'], 'name' => $spec['name']];
}

// Get doctors with schedules for today's day of week dengan mysqli
$currentDayOfWeek = bersihkanInput($currentDayOfWeek);
$doctorsQuery = "SELECT DISTINCT
            d.id,
            d.name,
            s.name as specialty,
            s.code as category,
            d.image,
            d.experience
        FROM doctors d
        LEFT JOIN specializations s ON d.specialization_id = s.id
        INNER JOIN doctor_schedules ds ON d.id = ds.doctor_id
        WHERE d.is_active = 1 
        AND ds.is_available = 1
        AND ds.day_of_week = '$currentDayOfWeek'
        ORDER BY d.name";

$doctorData = ambilData($doctorsQuery);
$doctors = [];

foreach ($doctorData as $row) {
    // Get available time slots for this doctor on current day
    $doctorId = bersihkanInput($row['id']);
    $slotQuery = "SELECT DISTINCT TIME_FORMAT(time_slot, '%H:%i') as slot 
                 FROM doctor_schedules 
                 WHERE doctor_id = '$doctorId' 
                 AND day_of_week = '$currentDayOfWeek' 
                 AND is_available = 1
                 ORDER BY time_slot";
    $slotsData = ambilData($slotQuery);
    $slots = [];
    foreach ($slotsData as $slot) {
        $slots[] = $slot['slot'];
    }
    
    // Fix image path untuk folder public
    $imagePath = $row['image'];
    if (!empty($imagePath) && strpos($imagePath, 'http') !== 0) {
        // Jika bukan URL eksternal, tambahkan ../
        if (strpos($imagePath, 'uploads/') === 0) {
            $imagePath = '../' . $imagePath;
        }
    }
    
    $doctors[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'specialty' => $row['specialty'],
        'category' => $row['category'],
        'image' => $imagePath,
        'experience' => $row['experience'],
        'slots' => $slots
    ];
}
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#00c652] to-[#00b349] text-white py-16 mt-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="text-center max-w-3xl mx-auto fade-in-up">
            <h1 class="text-4xl lg:text-5xl mb-4">Cari Jadwal & Buat Janji Temu</h1>
            <p class="text-xl text-white/90">
                Pilih spesialisasi dan temukan dokter yang tersedia
            </p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="container mx-auto px-4 lg:px-8 py-12">
    <div class="bg-white rounded-2xl shadow-lg p-6 lg:p-8 mb-8 fade-in-up">
        <div class="flex items-center gap-2 mb-6">
            <i data-lucide="stethoscope" class="w-6 h-6 text-[#00c652]"></i>
            <h2 class="text-2xl text-slate-900">Filter Pencarian</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Specialist Selection -->
            <div>
                <label class="block text-sm mb-2 text-slate-700">Pilih Spesialisasi</label>
                <div class="relative">
                    <select id="specialistFilter" 
                            class="w-full p-4 border-2 border-slate-200 rounded-xl hover:border-[#00c652] focus:border-[#00c652] focus:outline-none transition-colors cursor-pointer bg-white text-slate-900 appearance-none">
                        <?php foreach ($specialists as $specialist): ?>
                            <option value="<?= $specialist['id'] ?>"><?= $specialist['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <i data-lucide="chevron-down" class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 pointer-events-none"></i>
                </div>
            </div>

            <!-- Date Selection -->
            <div>
                <label class="block text-sm mb-2 text-slate-700">Pilih Tanggal</label>
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <button onclick="changeDateOffset(-1)" 
                                class="p-3 border-2 border-slate-200 rounded-xl hover:border-[#00c652] hover:bg-[#00c652]/5 transition-colors cursor-pointer">
                            <i data-lucide="chevron-left" class="w-5 h-5 text-slate-600"></i>
                        </button>
                        <div id="datePickerTrigger" class="flex-1 flex items-center justify-center gap-2 p-4 border-2 border-slate-200 rounded-xl bg-white hover:border-[#00c652] transition-colors cursor-pointer" onclick="toggleCustomDatePicker()">
                            <i data-lucide="calendar" class="w-5 h-5 text-[#00c652]"></i>
                            <span id="selectedDate" class="text-slate-900"></span>
                        </div>
                        <button onclick="changeDateOffset(1)" 
                                class="p-3 border-2 border-slate-200 rounded-xl hover:border-[#00c652] hover:bg-[#00c652]/5 transition-colors cursor-pointer">
                            <i data-lucide="chevron-right" class="w-5 h-5 text-slate-600"></i>
                        </button>
                    </div>

                    <!-- Hidden date input for picker with custom styling -->
                    <input type="date" id="dateInput" 
                           class="sr-only date-picker-input"
                           onchange="handleDateChange()"
                           style="color-scheme: light;">
                    
                    <style>
                    .date-picker-input::-webkit-calendar-picker-indicator {
                        display: none;
                    }
                    
                    .date-picker-input::-webkit-datetime-edit {
                        background: white;
                        border: 2px solid #e2e8f0;
                        border-radius: 0.75rem;
                        padding: 1rem;
                        font-size: 1rem;
                        color: #0f172a;
                    }
                    
                    .date-picker-input::-webkit-datetime-edit:focus {
                        border-color: #00c652;
                        outline: none;
                        box-shadow: 0 0 0 3px rgba(0, 198, 82, 0.1);
                    }
                    
                    .date-picker-input::-webkit-datetime-edit-fields-wrapper {
                        padding: 0;
                    }
                    
                    .date-picker-input::-webkit-datetime-edit-month-field,
                    .date-picker-input::-webkit-datetime-edit-day-field,
                    .date-picker-input::-webkit-datetime-edit-year-field {
                        color: #0f172a;
                        font-weight: 500;
                    }
                    
                    .date-picker-input::-webkit-datetime-edit-text {
                        color: #64748b;
                        padding: 0 0.25rem;
                    }
                    
                    /* Custom date picker popup styling */
                    .temp-date-picker {
                        background: white !important;
                        border: 2px solid #00c652 !important;
                        border-radius: 0.75rem !important;
                        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
                        font-family: inherit !important;
                        color: #0f172a !important;
                    }
                    
                    .temp-date-picker:focus {
                        outline: none !important;
                        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25), 0 0 0 3px rgba(0, 198, 82, 0.1) !important;
                    }
                    </style>

                    <button id="todayBtn" onclick="resetToToday()" 
                            class="w-full py-2 text-sm text-[#00c652] hover:bg-[#00c652]/10 rounded-xl transition-colors cursor-pointer hidden">
                        Kembali ke Hari Ini
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Doctor Cards Grid -->
    <div class="fade-in-up" style="animation-delay: 0.2s;">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl text-slate-900">Dokter Tersedia</h2>
            <p id="doctorCount" class="text-slate-600"></p>
        </div>

        <div id="doctorGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($doctors as $index => $doctor): ?>
                <div class="doctor-item bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow border border-slate-100 scale-in" 
                     data-category="<?= $doctor['category'] ?>"
                     style="animation-delay: <?= $index * 0.1 ?>s;">
                    <!-- Doctor Profile -->
                    <div class="flex items-start gap-4 mb-4 pb-4 border-b border-slate-100">
                        <div class="w-16 h-16 rounded-full overflow-hidden flex-shrink-0 ring-2 ring-[#00c652]/20">
                            <img src="<?= $doctor['image'] ?>" alt="<?= $doctor['name'] ?>" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg text-slate-900 mb-1 truncate"><?= $doctor['name'] ?></h3>
                            <p class="text-sm text-[#00c652] mb-2"><?= $doctor['specialty'] ?></p>
                            <div class="flex items-center gap-1.5 text-slate-600 text-sm">
                                <i data-lucide="award" class="w-4 h-4"></i>
                                <span><?= $doctor['experience'] ?> tahun pengalaman</span>
                            </div>
                        </div>
                    </div>

                    <!-- Available Time Slots -->
                    <div class="mb-4">
                        <div class="flex items-center gap-2 mb-3">
                            <i data-lucide="clock" class="w-4 h-4 text-slate-600"></i>
                            <p class="text-sm text-slate-600">Pilih Jadwal:</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($doctor['slots'] as $slot): ?>
                                <button onclick="selectTimeSlot(<?= $doctor['id'] ?>, '<?= $slot ?>')" 
                                        class="time-slot-btn time-slot-<?= $doctor['id'] ?> px-3 py-1.5 bg-slate-50 hover:bg-[#00c652] hover:text-white text-slate-700 rounded-lg text-sm transition-colors cursor-pointer border border-slate-200 hover:border-[#00c652]"
                                        data-doctor-id="<?= $doctor['id'] ?>"
                                        data-time="<?= $slot ?>">
                                    <?= $slot ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Book Appointment Button -->
                    <button id="bookBtn-<?= $doctor['id'] ?>" 
                            onclick="openBookingModalWithSelectedTime(<?= $doctor['id'] ?>, '<?= addslashes($doctor['name']) ?>', '<?= addslashes($doctor['specialty']) ?>', '<?= $doctor['image'] ?>', <?= $doctor['experience'] ?>)"
                            class="w-full bg-[#00c652] text-white py-3 rounded-xl transition-colors flex items-center justify-center gap-2 cursor-pointer hover:bg-[#00b349] btn-hover">
                        <i data-lucide="calendar" class="w-5 h-5"></i>
                        <span>Buat Janji</span>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- No Results -->
        <div id="noResults" class="bg-white rounded-2xl shadow-lg p-12 text-center hidden">
            <i data-lucide="stethoscope" class="w-16 h-16 text-slate-300 mx-auto mb-4"></i>
            <p class="text-slate-600 mb-2">Tidak ada dokter tersedia</p>
            <p class="text-sm text-slate-500">Coba pilih spesialisasi lain atau ubah tanggal</p>
        </div>
    </div>
</section>

<!-- Custom Date Picker Portal (Moved to end of body for proper z-index) -->
<div id="customDatePicker" class="hidden fixed bg-white border-2 border-[#00c652] rounded-xl shadow-2xl p-3 w-80" style="z-index: 99999;">
    <!-- Month/Year Navigation -->
    <div class="flex items-center justify-between mb-3">
        <button type="button" onclick="changeMonth(-1)" class="p-1.5 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">
            <i data-lucide="chevron-left" class="w-4 h-4 text-gray-600"></i>
        </button>
        <h3 id="currentMonthYear" class="text-sm font-semibold text-slate-900"></h3>
        <button type="button" onclick="changeMonth(1)" class="p-1.5 hover:bg-gray-100 rounded-lg transition-colors cursor-pointer">
            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-600"></i>
        </button>
    </div>
    
    <!-- Days of Week -->
    <div class="grid grid-cols-7 gap-1 mb-1">
        <div class="text-center text-xs font-medium text-gray-500 p-1">Min</div>
        <div class="text-center text-xs font-medium text-gray-500 p-1">Sen</div>
        <div class="text-center text-xs font-medium text-gray-500 p-1">Sel</div>
        <div class="text-center text-xs font-medium text-gray-500 p-1">Rab</div>
        <div class="text-center text-xs font-medium text-gray-500 p-1">Kam</div>
        <div class="text-center text-xs font-medium text-gray-500 p-1">Jum</div>
        <div class="text-center text-xs font-medium text-gray-500 p-1">Sab</div>
    </div>
    
    <!-- Calendar Grid -->
    <div id="calendarGrid" class="grid grid-cols-7 gap-1 mb-3">
        <!-- Days will be generated by JavaScript -->
    </div>
    
    <!-- Quick Actions -->
    <div class="flex gap-2 pt-2 border-t border-gray-200">
        <button type="button" onclick="selectToday()" class="px-3 py-1.5 text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors cursor-pointer">
            Hari Ini
        </button>
        <button type="button" onclick="closeCustomDatePicker()" class="px-3 py-1.5 text-xs bg-[#00c652] hover:bg-[#00b349] text-white rounded-lg transition-colors ml-auto cursor-pointer">
            Tutup
        </button>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="bookingModal" class="modal-backdrop fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 fade-in-up" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-200">
            <h2 class="text-2xl text-slate-900">Konfirmasi Janji</h2>
            <button onclick="closeBookingModal()" class="p-2 hover:bg-slate-100 rounded-lg transition-colors cursor-pointer">
                <i data-lucide="x" class="w-5 h-5 text-slate-600"></i>
            </button>
        </div>

        <!-- Doctor Info -->
        <div class="flex items-start gap-4 mb-6 p-4 bg-slate-50 rounded-xl">
            <div class="w-16 h-16 rounded-full overflow-hidden flex-shrink-0 ring-2 ring-[#00c652]/20">
                <img id="modalDoctorImage" src="" alt="" class="w-full h-full object-cover">
            </div>
            <div class="flex-1">
                <h3 id="modalDoctorName" class="text-lg text-slate-900 mb-1"></h3>
                <p id="modalDoctorSpecialty" class="text-sm text-[#00c652] mb-1"></p>
                <div class="flex items-center gap-1.5 text-slate-600 text-sm">
                    <i data-lucide="award" class="w-4 h-4"></i>
                    <span id="modalDoctorExperience"></span>
                </div>
            </div>
        </div>

        <!-- Appointment Details -->
        <div class="space-y-3 mb-6">
            <div class="flex items-center justify-between py-3 border-b border-slate-100">
                <div class="flex items-center gap-2 text-slate-600">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    <span>Tanggal</span>
                </div>
                <span id="modalDate" class="text-slate-900"></span>
            </div>
            <div class="flex items-center justify-between py-3 border-b border-slate-100">
                <div class="flex items-center gap-2 text-slate-600">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    <span>Waktu</span>
                </div>
                <span id="modalTime" class="text-slate-900"></span>
            </div>
        </div>

        <div class="flex gap-3">
            <button onclick="closeBookingModal()" 
                    class="flex-1 py-3 border-2 border-slate-200 rounded-xl hover:bg-slate-50 transition-colors cursor-pointer text-slate-700">
                Batal
            </button>
            <button onclick="confirmBooking()" 
                    class="flex-1 py-3 bg-[#00c652] text-white rounded-xl hover:bg-[#00b349] transition-colors cursor-pointer flex items-center justify-center gap-2">
                <i data-lucide="check" class="w-5 h-5"></i>
                <span>Konfirmasi</span>
            </button>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<script>
// Date management
let currentDateOffset = 0;
let currentSelectedDate = new Date();

function formatDate(date) {
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    const dayName = days[date.getDay()];
    const day = date.getDate();
    const month = months[date.getMonth()];
    const year = date.getFullYear();
    
    return `${dayName}, ${day} ${month} ${year}`;
}

function updateDateDisplay() {
    const today = new Date();
    today.setDate(today.getDate() + currentDateOffset);
    currentSelectedDate = new Date(today);
    
    document.getElementById('selectedDate').textContent = formatDate(today);
    document.getElementById('dateInput').value = today.toISOString().split('T')[0];
    
    // Show/hide "back to today" button
    const todayBtn = document.getElementById('todayBtn');
    if (currentDateOffset !== 0) {
        todayBtn.classList.remove('hidden');
    } else {
        todayBtn.classList.add('hidden');
    }
}

function changeDateOffset(offset) {
    const newOffset = currentDateOffset + offset;
    // Don't allow going to past dates
    if (newOffset < 0) return;
    
    currentDateOffset = newOffset;
    updateDateDisplay();
    loadDoctorsForCurrentDate();
}



// Custom Date Picker Variables
let currentCalendarDate = new Date();
let isCustomDatePickerOpen = false;

function toggleCustomDatePicker() {
    const picker = document.getElementById('customDatePicker');
    if (isCustomDatePickerOpen) {
        closeCustomDatePicker();
    } else {
        openCustomDatePicker();
    }
}

function openCustomDatePicker() {
    const picker = document.getElementById('customDatePicker');
    const trigger = document.getElementById('datePickerTrigger');
    currentCalendarDate = new Date(currentSelectedDate);
    
    // Calculate position based on trigger element (viewport coordinates)
    const triggerRect = trigger.getBoundingClientRect();
    
    // Position picker below the trigger using viewport coordinates
    picker.style.top = (triggerRect.bottom + 8) + 'px';
    picker.style.left = triggerRect.left + 'px';
    
    // Ensure picker doesn't go outside viewport
    const pickerWidth = 320; // w-80 = 320px
    const viewportWidth = window.innerWidth;
    const viewportHeight = window.innerHeight;
    
    // Adjust horizontal position if needed
    if (triggerRect.left + pickerWidth > viewportWidth) {
        picker.style.left = (viewportWidth - pickerWidth - 16) + 'px';
    }
    
    // Adjust vertical position if needed (show above if not enough space below)
    if (triggerRect.bottom + 400 > viewportHeight) { // Approximate picker height
        picker.style.top = (triggerRect.top - 400 - 8) + 'px';
    }
    
    picker.classList.remove('hidden');
    isCustomDatePickerOpen = true;
    
    updateCalendarDisplay();
    
    // Update position on scroll
    window.addEventListener('scroll', updatePickerPosition);
    window.addEventListener('resize', updatePickerPosition);
    
    // Close picker when clicking outside
    setTimeout(() => {
        document.addEventListener('click', handleOutsideClick);
    }, 100);
}

function updatePickerPosition() {
    if (!isCustomDatePickerOpen) return;
    
    const picker = document.getElementById('customDatePicker');
    const trigger = document.getElementById('datePickerTrigger');
    
    // Recalculate position when scrolling
    const triggerRect = trigger.getBoundingClientRect();
    
    // If trigger is out of view, close the picker
    if (triggerRect.bottom < 0 || triggerRect.top > window.innerHeight) {
        closeCustomDatePicker();
        return;
    }
    
    // Update position
    picker.style.top = (triggerRect.bottom + 8) + 'px';
    picker.style.left = triggerRect.left + 'px';
    
    // Adjust if going outside viewport
    const pickerWidth = 320;
    const viewportWidth = window.innerWidth;
    const viewportHeight = window.innerHeight;
    
    if (triggerRect.left + pickerWidth > viewportWidth) {
        picker.style.left = (viewportWidth - pickerWidth - 16) + 'px';
    }
    
    if (triggerRect.bottom + 400 > viewportHeight) {
        picker.style.top = (triggerRect.top - 400 - 8) + 'px';
    }
}

function closeCustomDatePicker() {
    const picker = document.getElementById('customDatePicker');
    picker.classList.add('hidden');
    isCustomDatePickerOpen = false;
    
    // Remove all event listeners
    document.removeEventListener('click', handleOutsideClick);
    window.removeEventListener('scroll', updatePickerPosition);
    window.removeEventListener('resize', updatePickerPosition);
}

function handleOutsideClick(event) {
    const picker = document.getElementById('customDatePicker');
    const trigger = document.getElementById('datePickerTrigger');
    
    if (!picker.contains(event.target) && !trigger.contains(event.target)) {
        closeCustomDatePicker();
    }
}

function updateCalendarDisplay() {
    const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const monthYear = document.getElementById('currentMonthYear');
    const calendarGrid = document.getElementById('calendarGrid');
    
    // Update month/year display
    monthYear.textContent = monthNames[currentCalendarDate.getMonth()] + ' ' + currentCalendarDate.getFullYear();
    
    // Clear calendar grid
    calendarGrid.innerHTML = '';
    
    // Get first day of month and number of days
    const firstDay = new Date(currentCalendarDate.getFullYear(), currentCalendarDate.getMonth(), 1);
    const lastDay = new Date(currentCalendarDate.getFullYear(), currentCalendarDate.getMonth() + 1, 0);
    const startDate = new Date(firstDay);
    
    // Adjust start date to Sunday (0 = Sunday)
    startDate.setDate(startDate.getDate() - firstDay.getDay());
    
    // Generate 42 days (6 weeks)
    for (let i = 0; i < 42; i++) {
        const cellDate = new Date(startDate);
        cellDate.setDate(startDate.getDate() + i);
        
        const dayElement = document.createElement('button');
        dayElement.type = 'button';
        dayElement.textContent = cellDate.getDate();
        dayElement.className = 'p-1.5 text-xs rounded-md transition-colors hover:bg-gray-100 h-8 w-8 flex items-center justify-center';
        
        // Check if date is in current month
        if (cellDate.getMonth() !== currentCalendarDate.getMonth()) {
            dayElement.className += ' text-gray-300';
        } else {
            dayElement.className += ' text-gray-700 hover:bg-[#00c652]/10';
        }
        
        // Check if date is today
        const today = new Date();
        if (cellDate.toDateString() === today.toDateString()) {
            dayElement.className += ' bg-blue-100 text-blue-600 font-semibold';
        }
        
        // Check if date is selected
        if (cellDate.toDateString() === currentSelectedDate.toDateString()) {
            dayElement.className += ' bg-[#00c652] text-white font-semibold hover:bg-[#00b349]';
        }
        
        // Check if date is in the past
        const todayOnly = new Date();
        todayOnly.setHours(0, 0, 0, 0);
        const cellDateOnly = new Date(cellDate);
        cellDateOnly.setHours(0, 0, 0, 0);
        
        if (cellDateOnly < todayOnly) {
            dayElement.className += ' text-gray-300 cursor-not-allowed';
            dayElement.disabled = true;
        } else {
            dayElement.onclick = () => selectDate(cellDate);
        }
        
        calendarGrid.appendChild(dayElement);
    }
    
    lucide.createIcons();
}

function changeMonth(direction) {
    currentCalendarDate.setMonth(currentCalendarDate.getMonth() + direction);
    updateCalendarDisplay();
}

function selectDate(date) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const selectedDate = new Date(date);
    selectedDate.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        return; // Don't allow past dates
    }
    
    // Calculate offset from today
    const diffTime = selectedDate.getTime() - today.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    currentDateOffset = diffDays;
    currentSelectedDate = new Date(selectedDate);
    
    updateDateDisplay();
    loadDoctorsForCurrentDate();
    closeCustomDatePicker();
}

function selectToday() {
    const today = new Date();
    currentDateOffset = 0;
    currentSelectedDate = new Date(today);
    
    updateDateDisplay();
    loadDoctorsForCurrentDate();
    closeCustomDatePicker();
}

function handleDateChange() {
    const selectedDate = document.getElementById('dateInput').value;
    if (!selectedDate) return;
    
    const selected = new Date(selectedDate);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    selected.setHours(0, 0, 0, 0);
    
    // Calculate offset from today
    const diffTime = selected.getTime() - today.getTime();
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays < 0) {
        // Reset to today if trying to select past date
        resetToToday();
        return;
    }
    
    currentDateOffset = diffDays;
    currentSelectedDate = new Date(selected);
    updateDateDisplay();
    loadDoctorsForCurrentDate();
}

function resetToToday() {
    currentDateOffset = 0;
    updateDateDisplay();
    loadDoctorsForCurrentDate();
}

function loadDoctorsForCurrentDate() {
    const dayOfWeek = currentSelectedDate.toLocaleDateString('en-US', { weekday: 'long' }).toLowerCase();
    const dateString = currentSelectedDate.toISOString().split('T')[0];
    
    // Show loading
    showLoading();
    
    // AJAX request to get doctors for selected date
    const formData = new FormData();
    formData.append('date', dateString);
    formData.append('day_of_week', dayOfWeek);
    
    fetch('../ajax/get-doctors-by-date.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            updateDoctorGrid(data.doctors);
        } else {
            showToast(data.message || 'Gagal memuat data dokter', 'error');
        }
    })
    .catch(error => {
        hideLoading();
        console.error('Error:', error);
        showToast('Terjadi kesalahan saat memuat data', 'error');
    });
}



function updateDoctorGrid(doctors) {
    const doctorGrid = document.getElementById('doctorGrid');
    const noResults = document.getElementById('noResults');
    
    // Reset selected times when date changes
    selectedTimes = {};
    selectedDoctor = null;
    selectedTime = null;
    
    if (!doctors || doctors.length === 0) {
        doctorGrid.innerHTML = '';
        doctorGrid.style.display = 'none';
        noResults.style.display = 'block';
        document.getElementById('doctorCount').textContent = '0 dokter ditemukan';
        return;
    }
    
    doctorGrid.style.display = 'grid';
    noResults.style.display = 'none';
    
    let doctorHTML = '';
    doctors.forEach((doctor, index) => {
        const slotsHTML = doctor.slots.map(slot => 
            `<button onclick="selectTimeSlot(${doctor.id}, '${slot}')" 
                     class="time-slot-btn time-slot-${doctor.id} px-3 py-1.5 bg-slate-50 hover:bg-[#00c652] hover:text-white text-slate-700 rounded-lg text-sm transition-colors cursor-pointer border border-slate-200 hover:border-[#00c652]"
                     data-doctor-id="${doctor.id}"
                     data-time="${slot}">
                ${slot}
            </button>`
        ).join('');
        
        doctorHTML += `
            <div class="doctor-item bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-shadow border border-slate-100 scale-in" 
                 data-category="${doctor.category}"
                 style="animation-delay: ${index * 0.1}s;">
                <div class="flex items-start gap-4 mb-4 pb-4 border-b border-slate-100">
                    <div class="w-16 h-16 rounded-full overflow-hidden flex-shrink-0 ring-2 ring-[#00c652]/20">
                        <img src="${doctor.image}" alt="${doctor.name}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg text-slate-900 mb-1 truncate">${doctor.name}</h3>
                        <p class="text-sm text-[#00c652] mb-2">${doctor.specialty}</p>
                        <div class="flex items-center gap-1.5 text-slate-600 text-sm">
                            <i data-lucide="award" class="w-4 h-4"></i>
                            <span>${doctor.experience} tahun pengalaman</span>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="flex items-center gap-2 mb-3">
                        <i data-lucide="clock" class="w-4 h-4 text-slate-600"></i>
                        <p class="text-sm text-slate-600">Pilih Jadwal:</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        ${slotsHTML}
                    </div>
                </div>
                <button id="bookBtn-${doctor.id}" 
                        onclick="openBookingModalWithSelectedTime(${doctor.id}, '${doctor.name.replace(/'/g, "\\'")}', '${doctor.specialty.replace(/'/g, "\\'")}', '${doctor.image}', ${doctor.experience})"
                        class="w-full bg-[#00c652] text-white py-3 rounded-xl transition-colors flex items-center justify-center gap-2 cursor-pointer hover:bg-[#00b349] btn-hover">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                    <span>Buat Janji</span>
                </button>
            </div>
        `;
    });
    
    doctorGrid.innerHTML = doctorHTML;
    lucide.createIcons();
    
    // Update filter after loading new data
    filterDoctors();
}

// Filter doctors
function filterDoctors() {
    const selectedCategory = document.getElementById('specialistFilter').value;
    const doctorItems = document.querySelectorAll('.doctor-item');
    const noResults = document.getElementById('noResults');
    let visibleCount = 0;

    doctorItems.forEach(item => {
        const itemCategory = item.getAttribute('data-category');
        if (selectedCategory === 'all' || selectedCategory === itemCategory) {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    // Update count
    document.getElementById('doctorCount').textContent = `${visibleCount} dokter ditemukan`;

    // Show/hide no results
    if (visibleCount === 0) {
        document.getElementById('doctorGrid').style.display = 'none';
        noResults.style.display = 'block';
    } else {
        document.getElementById('doctorGrid').style.display = 'grid';
        noResults.style.display = 'none';
    }
}

// Time slot selection
let selectedTimes = {};
let selectedDoctor = null;
let selectedTime = null;

function selectTimeSlot(doctorId, time) {
    // Store selected time
    selectedTimes[doctorId] = time;
    selectedDoctor = doctorId;
    selectedTime = time;
    
    // Update UI - remove active class from all slots for this doctor
    const allSlots = document.querySelectorAll('.time-slot-' + doctorId);
    allSlots.forEach(slot => {
        slot.classList.remove('bg-[#00c652]', 'text-white', 'border-[#00c652]');
        slot.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200');
    });
    
    // Add active class to selected slot
    event.target.classList.remove('bg-slate-50', 'text-slate-700', 'border-slate-200');
    event.target.classList.add('bg-[#00c652]', 'text-white', 'border-[#00c652]');
}

function openBookingModalWithSelectedTime(doctorId, name, specialty, image, experience) {
    const time = selectedTimes[doctorId];
    if (!time) {
        showToast('Silakan pilih jadwal terlebih dahulu', 'error');
        return;
    }
    
    // Set global variables
    selectedDoctor = doctorId;
    selectedTime = time;
    
    document.getElementById('modalDoctorImage').src = image;
    document.getElementById('modalDoctorImage').alt = name;
    document.getElementById('modalDoctorName').textContent = name;
    document.getElementById('modalDoctorSpecialty').textContent = specialty;
    document.getElementById('modalDoctorExperience').textContent = experience + ' tahun';
    
    document.getElementById('modalDate').textContent = formatDate(currentSelectedDate);
    document.getElementById('modalTime').textContent = time;
    
    const modal = document.getElementById('bookingModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    lucide.createIcons();
}

function closeBookingModal() {
    const modal = document.getElementById('bookingModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function confirmBooking() {
    if (!selectedDoctor || !selectedTime) {
        showToast('Pilih dokter dan waktu terlebih dahulu', 'error');
        return;
    }
    
    showLoading();
    
    const formData = new FormData();
    formData.append('doctor_id', selectedDoctor);
    formData.append('appointment_date', getFormattedDate());
    formData.append('time_slot', selectedTime);
    
    fetch('../ajax/book-appointment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();
        if (data.success) {
            showToast(data.message, 'success');
            closeBookingModal();
            
            // Reset selected times
            selectedTimes = {};
            selectedTime = null;
            
            // Reset all time slot buttons
            document.querySelectorAll('.time-slot-btn').forEach(slot => {
                slot.classList.remove('bg-[#00c652]', 'text-white', 'border-[#00c652]');
                slot.classList.add('bg-slate-50', 'text-slate-700', 'border-slate-200');
            });
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        hideLoading();
        showToast('Terjadi kesalahan', 'error');
    });
}

// Helper to get formatted date (YYYY-MM-DD)
function getFormattedDate() {
    return document.getElementById('dateInput').value;
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Set today's date and minimum date
    const today = new Date();
    document.getElementById('dateInput').value = today.toISOString().split('T')[0];
    document.getElementById('dateInput').min = today.toISOString().split('T')[0];
    
    // Initialize display
    updateDateDisplay();
    filterDoctors();
    
    // Add event listener to specialist filter
    document.getElementById('specialistFilter').addEventListener('change', filterDoctors);
    
    // Close modal on backdrop click
    document.getElementById('bookingModal').addEventListener('click', closeBookingModal);
});
</script>
