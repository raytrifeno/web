USE hospital;

-- ====================================
-- 1. INSERT ADMIN ACCOUNT
-- ====================================
-- Password: admin123 
INSERT INTO admins (username, email, password, full_name, role) VALUES
('admin', 'admin@hospital.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Admin', 'super_admin');

-- ====================================
-- 2. INSERT SPECIALIZATIONS
-- ====================================
INSERT INTO specializations (code, name, description) VALUES
('general', 'Dokter Umum', 'Pelayanan kesehatan umum untuk berbagai keluhan medis'),
('internal', 'Penyakit Dalam', 'Spesialis diagnosis dan pengobatan penyakit dalam tubuh'),
('cardiology', 'Kardiologi', 'Spesialis jantung dan pembuluh darah'),
('pediatrics', 'Anak', 'Spesialis kesehatan dan penyakit anak'),
('obstetrics', 'Kandungan', 'Spesialis kesehatan reproduksi wanita dan kehamilan'),
('surgery', 'Bedah', 'Spesialis tindakan operasi dan pembedahan'),
('dermatology', 'Kulit & Kelamin', 'Spesialis penyakit kulit dan kelamin'),
('neurology', 'Neurologi', 'Spesialis penyakit saraf dan sistem saraf');

-- ====================================
-- 3. INSERT DOCTORS
-- ====================================
INSERT INTO doctors (name, specialization_id, image, experience, phone, email, location, availability, about) VALUES
-- Doctor 1
('Dr. Sarah Anderson, Sp.PD', 2, 'https://images.unsplash.com/photo-1632054226752-b1b40867f7a5?w=400&q=80', 15, 
 '+62 812-3456-7890', 'dr.sarah@hospital.com', 'Gedung A, Lt. 3', 'Senin - Jumat',
 'Spesialis penyakit dalam dengan pengalaman luas dalam menangani diabetes, hipertensi, dan penyakit kardiovaskular.'),

-- Doctor 2
('Dr. Michael Chen, Sp.JP', 3, 'https://images.unsplash.com/photo-1580281845022-233f93de0671?w=400&q=80', 18, 
 '+62 812-3456-7891', 'dr.michael@hospital.com', 'Gedung A, Lt. 2', 'Selasa - Sabtu',
 'Ahli kardiologi dengan spesialisasi dalam kateterisasi jantung dan perawatan penyakit jantung koroner.'),

-- Doctor 3
('Dr. Rina Wijaya, Sp.A', 4, 'https://images.unsplash.com/photo-1755189118414-14c8dacdb082?w=400&q=80', 12, 
 '+62 812-3456-7892', 'dr.rina@hospital.com', 'Gedung B, Lt. 1', 'Senin - Sabtu',
 'Dokter anak yang berpengalaman dalam menangani tumbuh kembang anak, vaksinasi, dan penyakit anak.'),

-- Doctor 4
('Dr. James Wilson, Sp.OG', 5, 'https://images.unsplash.com/photo-1631558554770-74e921444006?w=400&q=80', 20, 
 '+62 812-3456-7893', 'dr.james@hospital.com', 'Gedung B, Lt. 3', 'Rabu - Minggu',
 'Spesialis obstetri dan ginekologi dengan keahlian khusus dalam persalinan dan kesehatan reproduksi wanita.'),

-- Doctor 5
('Dr. Ahmad Santoso, Sp.B', 6, 'https://images.unsplash.com/photo-1758691461513-88a0aef72160?w=400&q=80', 22, 
 '+62 812-3456-7894', 'dr.ahmad@hospital.com', 'Gedung A, Lt. 1', 'Senin - Jumat',
 'Ahli bedah umum dan laparoskopi dengan pengalaman luas dalam operasi minimal invasif.'),

-- Doctor 6
('Dr. Lisa Tan, Sp.KK', 7, 'https://images.unsplash.com/photo-1758691462284-9eeec33fb0e7?w=400&q=80', 10, 
 '+62 812-3456-7895', 'dr.lisa@hospital.com', 'Gedung B, Lt. 2', 'Selasa - Sabtu',
 'Spesialis dermatologi dan venereologi dengan fokus pada perawatan kulit estetik dan medis.'),

-- Doctor 7
('Dr. Budi Hartono, Sp.PD', 2, 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&q=80', 16, 
 '+62 812-3456-7896', 'dr.budi@hospital.com', 'Gedung A, Lt. 3', 'Senin - Jumat',
 'Spesialis penyakit dalam dengan fokus pada penanganan penyakit kronis dan geriatri.'),

-- Doctor 8
('Dr. Maria Santos', 1, 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400&q=80', 8, 
 '+62 812-3456-7897', 'dr.maria@hospital.com', 'Gedung C, Lt. 1', 'Senin - Sabtu',
 'Dokter umum dengan pengalaman menangani berbagai keluhan kesehatan ringan hingga sedang.');

-- ====================================
-- 4. INSERT DOCTOR EDUCATION
-- ====================================
INSERT INTO doctor_education (doctor_id, institution, degree, display_order) VALUES
-- Dr. Sarah
(1, 'Universitas Indonesia', 'S1 Kedokteran', 1),
(1, 'Royal College of Physicians, UK', 'Spesialis Penyakit Dalam', 2),

-- Dr. Michael
(2, 'National University of Singapore', 'S1 Kedokteran', 1),
(2, 'Harvard Medical School', 'Spesialis Kardiologi', 2),

-- Dr. Rina
(3, 'Universitas Gadjah Mada', 'S1 Kedokteran', 1),
(3, 'Pediatric Institute, Australia', 'Spesialis Anak', 2),

-- Dr. James
(4, 'Johns Hopkins University', 'S1 Kedokteran', 1),
(4, 'RCOG, London', 'Spesialis Kandungan', 2),

-- Dr. Ahmad
(5, 'Universitas Airlangga', 'S1 Kedokteran', 1),
(5, 'Mayo Clinic, USA', 'Spesialis Bedah', 2),

-- Dr. Lisa
(6, 'Universitas Indonesia', 'S1 Kedokteran', 1),
(6, 'Singapore General Hospital', 'Spesialis Kulit & Kelamin', 2),

-- Dr. Budi
(7, 'Universitas Padjadjaran', 'S1 Kedokteran', 1),
(7, 'RSCM Jakarta', 'Spesialis Penyakit Dalam', 2),

-- Dr. Maria
(8, 'Universitas Diponegoro', 'S1 Kedokteran', 1);


-- ====================================
-- 6. INSERT DOCTOR SCHEDULES
-- ====================================
-- Dr. Sarah (Senin-Jumat, 09:00-15:00)
INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, max_patients) VALUES
(1, 'monday', '09:00:00', 5), (1, 'monday', '10:00:00', 5), (1, 'monday', '11:00:00', 5), (1, 'monday', '14:00:00', 5), (1, 'monday', '15:00:00', 5),
(1, 'tuesday', '09:00:00', 5), (1, 'tuesday', '10:00:00', 5), (1, 'tuesday', '11:00:00', 5), (1, 'tuesday', '14:00:00', 5), (1, 'tuesday', '15:00:00', 5),
(1, 'wednesday', '09:00:00', 5), (1, 'wednesday', '10:00:00', 5), (1, 'wednesday', '11:00:00', 5), (1, 'wednesday', '14:00:00', 5), (1, 'wednesday', '15:00:00', 5),
(1, 'thursday', '09:00:00', 5), (1, 'thursday', '10:00:00', 5), (1, 'thursday', '11:00:00', 5), (1, 'thursday', '14:00:00', 5), (1, 'thursday', '15:00:00', 5),
(1, 'friday', '09:00:00', 5), (1, 'friday', '10:00:00', 5), (1, 'friday', '11:00:00', 5), (1, 'friday', '14:00:00', 5), (1, 'friday', '15:00:00', 5);

-- Dr. Michael (Selasa-Sabtu, 10:00-16:00)
INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, max_patients) VALUES
(2, 'tuesday', '10:00:00', 5), (2, 'tuesday', '11:00:00', 5), (2, 'tuesday', '13:00:00', 5), (2, 'tuesday', '14:00:00', 5), (2, 'tuesday', '16:00:00', 5),
(2, 'wednesday', '10:00:00', 5), (2, 'wednesday', '11:00:00', 5), (2, 'wednesday', '13:00:00', 5), (2, 'wednesday', '14:00:00', 5), (2, 'wednesday', '16:00:00', 5),
(2, 'thursday', '10:00:00', 5), (2, 'thursday', '11:00:00', 5), (2, 'thursday', '13:00:00', 5), (2, 'thursday', '14:00:00', 5), (2, 'thursday', '16:00:00', 5),
(2, 'friday', '10:00:00', 5), (2, 'friday', '11:00:00', 5), (2, 'friday', '13:00:00', 5), (2, 'friday', '14:00:00', 5), (2, 'friday', '16:00:00', 5),
(2, 'saturday', '10:00:00', 5), (2, 'saturday', '11:00:00', 5), (2, 'saturday', '13:00:00', 5), (2, 'saturday', '14:00:00', 5), (2, 'saturday', '16:00:00', 5);

-- Dr. Rina (Senin-Sabtu, 08:00-15:00)
INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, max_patients) VALUES
(3, 'monday', '08:00:00', 5), (3, 'monday', '09:00:00', 5), (3, 'monday', '10:00:00', 5), (3, 'monday', '13:00:00', 5), (3, 'monday', '14:00:00', 5), (3, 'monday', '15:00:00', 5),
(3, 'tuesday', '08:00:00', 5), (3, 'tuesday', '09:00:00', 5), (3, 'tuesday', '10:00:00', 5), (3, 'tuesday', '13:00:00', 5), (3, 'tuesday', '14:00:00', 5), (3, 'tuesday', '15:00:00', 5),
(3, 'wednesday', '08:00:00', 5), (3, 'wednesday', '09:00:00', 5), (3, 'wednesday', '10:00:00', 5), (3, 'wednesday', '13:00:00', 5), (3, 'wednesday', '14:00:00', 5), (3, 'wednesday', '15:00:00', 5),
(3, 'thursday', '08:00:00', 5), (3, 'thursday', '09:00:00', 5), (3, 'thursday', '10:00:00', 5), (3, 'thursday', '13:00:00', 5), (3, 'thursday', '14:00:00', 5), (3, 'thursday', '15:00:00', 5),
(3, 'friday', '08:00:00', 5), (3, 'friday', '09:00:00', 5), (3, 'friday', '10:00:00', 5), (3, 'friday', '13:00:00', 5), (3, 'friday', '14:00:00', 5), (3, 'friday', '15:00:00', 5),
(3, 'saturday', '08:00:00', 5), (3, 'saturday', '09:00:00', 5), (3, 'saturday', '10:00:00', 5), (3, 'saturday', '13:00:00', 5), (3, 'saturday', '14:00:00', 5), (3, 'saturday', '15:00:00', 5);

-- Dr. James (Rabu-Minggu, 09:00-16:00)
INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, max_patients) VALUES
(4, 'wednesday', '09:00:00', 5), (4, 'wednesday', '11:00:00', 5), (4, 'wednesday', '13:00:00', 5), (4, 'wednesday', '15:00:00', 5), (4, 'wednesday', '16:00:00', 5),
(4, 'thursday', '09:00:00', 5), (4, 'thursday', '11:00:00', 5), (4, 'thursday', '13:00:00', 5), (4, 'thursday', '15:00:00', 5), (4, 'thursday', '16:00:00', 5),
(4, 'friday', '09:00:00', 5), (4, 'friday', '11:00:00', 5), (4, 'friday', '13:00:00', 5), (4, 'friday', '15:00:00', 5), (4, 'friday', '16:00:00', 5),
(4, 'saturday', '09:00:00', 5), (4, 'saturday', '11:00:00', 5), (4, 'saturday', '13:00:00', 5), (4, 'saturday', '15:00:00', 5), (4, 'saturday', '16:00:00', 5),
(4, 'sunday', '09:00:00', 5), (4, 'sunday', '11:00:00', 5), (4, 'sunday', '13:00:00', 5), (4, 'sunday', '15:00:00', 5), (4, 'sunday', '16:00:00', 5);

-- Dr. Ahmad (Senin-Jumat, 08:00-14:00)
INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, max_patients) VALUES
(5, 'monday', '08:00:00', 5), (5, 'monday', '09:00:00', 5), (5, 'monday', '10:00:00', 5), (5, 'monday', '14:00:00', 5),
(5, 'tuesday', '08:00:00', 5), (5, 'tuesday', '09:00:00', 5), (5, 'tuesday', '10:00:00', 5), (5, 'tuesday', '14:00:00', 5),
(5, 'wednesday', '08:00:00', 5), (5, 'wednesday', '09:00:00', 5), (5, 'wednesday', '10:00:00', 5), (5, 'wednesday', '14:00:00', 5),
(5, 'thursday', '08:00:00', 5), (5, 'thursday', '09:00:00', 5), (5, 'thursday', '10:00:00', 5), (5, 'thursday', '14:00:00', 5),
(5, 'friday', '08:00:00', 5), (5, 'friday', '09:00:00', 5), (5, 'friday', '10:00:00', 5), (5, 'friday', '14:00:00', 5);

-- Dr. Lisa (Selasa-Sabtu, 09:00-16:00)
INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, max_patients) VALUES
(6, 'tuesday', '09:00:00', 5), (6, 'tuesday', '10:00:00', 5), (6, 'tuesday', '11:00:00', 5), (6, 'tuesday', '13:00:00', 5), (6, 'tuesday', '14:00:00', 5), (6, 'tuesday', '15:00:00', 5), (6, 'tuesday', '16:00:00', 5),
(6, 'wednesday', '09:00:00', 5), (6, 'wednesday', '10:00:00', 5), (6, 'wednesday', '11:00:00', 5), (6, 'wednesday', '13:00:00', 5), (6, 'wednesday', '14:00:00', 5), (6, 'wednesday', '15:00:00', 5), (6, 'wednesday', '16:00:00', 5),
(6, 'thursday', '09:00:00', 5), (6, 'thursday', '10:00:00', 5), (6, 'thursday', '11:00:00', 5), (6, 'thursday', '13:00:00', 5), (6, 'thursday', '14:00:00', 5), (6, 'thursday', '15:00:00', 5), (6, 'thursday', '16:00:00', 5),
(6, 'friday', '09:00:00', 5), (6, 'friday', '10:00:00', 5), (6, 'friday', '11:00:00', 5), (6, 'friday', '13:00:00', 5), (6, 'friday', '14:00:00', 5), (6, 'friday', '15:00:00', 5), (6, 'friday', '16:00:00', 5),
(6, 'saturday', '09:00:00', 5), (6, 'saturday', '10:00:00', 5), (6, 'saturday', '11:00:00', 5), (6, 'saturday', '13:00:00', 5), (6, 'saturday', '14:00:00', 5), (6, 'saturday', '15:00:00', 5), (6, 'saturday', '16:00:00', 5);

-- Dr. Budi (Senin-Jumat, 11:00-16:00)
INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, max_patients) VALUES
(7, 'monday', '11:00:00', 5), (7, 'monday', '13:00:00', 5), (7, 'monday', '14:00:00', 5), (7, 'monday', '15:00:00', 5), (7, 'monday', '16:00:00', 5),
(7, 'tuesday', '11:00:00', 5), (7, 'tuesday', '13:00:00', 5), (7, 'tuesday', '14:00:00', 5), (7, 'tuesday', '15:00:00', 5), (7, 'tuesday', '16:00:00', 5),
(7, 'wednesday', '11:00:00', 5), (7, 'wednesday', '13:00:00', 5), (7, 'wednesday', '14:00:00', 5), (7, 'wednesday', '15:00:00', 5), (7, 'wednesday', '16:00:00', 5),
(7, 'thursday', '11:00:00', 5), (7, 'thursday', '13:00:00', 5), (7, 'thursday', '14:00:00', 5), (7, 'thursday', '15:00:00', 5), (7, 'thursday', '16:00:00', 5),
(7, 'friday', '11:00:00', 5), (7, 'friday', '13:00:00', 5), (7, 'friday', '14:00:00', 5), (7, 'friday', '15:00:00', 5), (7, 'friday', '16:00:00', 5);

-- Dr. Maria (Senin-Sabtu, 08:00-16:00)
INSERT INTO doctor_schedules (doctor_id, day_of_week, time_slot, max_patients) VALUES
(8, 'monday', '08:00:00', 5), (8, 'monday', '09:00:00', 5), (8, 'monday', '10:00:00', 5), (8, 'monday', '11:00:00', 5), (8, 'monday', '13:00:00', 5), (8, 'monday', '14:00:00', 5), (8, 'monday', '15:00:00', 5), (8, 'monday', '16:00:00', 5),
(8, 'tuesday', '08:00:00', 5), (8, 'tuesday', '09:00:00', 5), (8, 'tuesday', '10:00:00', 5), (8, 'tuesday', '11:00:00', 5), (8, 'tuesday', '13:00:00', 5), (8, 'tuesday', '14:00:00', 5), (8, 'tuesday', '15:00:00', 5), (8, 'tuesday', '16:00:00', 5),
(8, 'wednesday', '08:00:00', 5), (8, 'wednesday', '09:00:00', 5), (8, 'wednesday', '10:00:00', 5), (8, 'wednesday', '11:00:00', 5), (8, 'wednesday', '13:00:00', 5), (8, 'wednesday', '14:00:00', 5), (8, 'wednesday', '15:00:00', 5), (8, 'wednesday', '16:00:00', 5),
(8, 'thursday', '08:00:00', 5), (8, 'thursday', '09:00:00', 5), (8, 'thursday', '10:00:00', 5), (8, 'thursday', '11:00:00', 5), (8, 'thursday', '13:00:00', 5), (8, 'thursday', '14:00:00', 5), (8, 'thursday', '15:00:00', 5), (8, 'thursday', '16:00:00', 5),
(8, 'friday', '08:00:00', 5), (8, 'friday', '09:00:00', 5), (8, 'friday', '10:00:00', 5), (8, 'friday', '11:00:00', 5), (8, 'friday', '13:00:00', 5), (8, 'friday', '14:00:00', 5), (8, 'friday', '15:00:00', 5), (8, 'friday', '16:00:00', 5),
(8, 'saturday', '08:00:00', 5), (8, 'saturday', '09:00:00', 5), (8, 'saturday', '10:00:00', 5), (8, 'saturday', '11:00:00', 5), (8, 'saturday', '13:00:00', 5), (8, 'saturday', '14:00:00', 5), (8, 'saturday', '15:00:00', 5), (8, 'saturday', '16:00:00', 5);
