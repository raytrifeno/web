<?php
require_once '../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
    exit;
}

$date = $_POST['date'] ?? '';
$dayOfWeek = $_POST['day_of_week'] ?? '';

if (empty($date) || empty($dayOfWeek)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

try {
    $dayOfWeek = bersihkanInput($dayOfWeek);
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
            AND ds.day_of_week = '$dayOfWeek'
            ORDER BY d.name";

    $doctorData = ambilData($doctorsQuery);
    $doctors = [];

    foreach ($doctorData as $row) {
        // Get available time slots for this doctor on specified day
        $doctorId = bersihkanInput($row['id']);
        $slotQuery = "SELECT DISTINCT TIME_FORMAT(time_slot, '%H:%i') as slot 
                     FROM doctor_schedules 
                     WHERE doctor_id = '$doctorId' 
                     AND day_of_week = '$dayOfWeek' 
                     AND is_available = 1
                     ORDER BY time_slot";
        $slotsData = ambilData($slotQuery);
        $slots = [];
        foreach ($slotsData as $slot) {
            $slots[] = $slot['slot'];
        }
        
        // Fix image path - AJAX response akan digunakan di public/schedule.php
        // Jadi path harus relatif dari folder public/
        $imagePath = $row['image'];
        if (!empty($imagePath) && strpos($imagePath, 'http') !== 0) {
            // Jika bukan URL eksternal
            if (strpos($imagePath, '../') === false && strpos($imagePath, 'uploads/') === 0) {
                // Tambahkan ../ untuk akses dari public/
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

    echo json_encode([
        'success' => true, 
        'doctors' => $doctors,
        'message' => count($doctors) . ' dokter ditemukan untuk tanggal ' . $date
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
?>