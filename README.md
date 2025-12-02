# Anahita Hospital - Website PHP

Website rumah sakit modern yang dibangun dengan PHP, Vanilla JavaScript, CSS, dan Tailwind CSS v4.1 (CDN).

## 📋 Deskripsi

Project ini merupakan konversi dari aplikasi React/TypeScript ke PHP murni dengan mempertahankan seluruh styling dan desain visual yang sama. Website ini menyediakan platform untuk manajemen rumah sakit dengan fitur-fitur lengkap.

## ✨ Fitur Utama

### 1. Halaman Landing (index.php)
- Hero section dengan statistik rumah sakit
- Section layanan (Cari Dokter, Jadwal Dokter, Layanan Apotek)
- Section tentang kami (Fasilitas, Dokter, Apotek)
- Section fasilitas dengan 8 fasilitas rumah sakit
- Animasi scroll yang smooth
- Desain responsive

### 2. Halaman Login (login.php)
- Form login dengan validasi
- Toggle show/hide password
- Social login buttons (Google, Facebook)
- Split screen design dengan gambar
- Remember me functionality

### 3. Halaman Register (register.php)
- Form pendaftaran lengkap
- Validasi form (email, phone, password)
- Terms & conditions checkbox
- Confirm password matching
- Split screen design

### 4. Halaman Doctors (doctors.php)
- Daftar 6 dokter spesialis
- Search dan filter berdasarkan spesialisasi
- Detail dokter dalam modal
- Form booking appointment
- Rating dan reviews
- Informasi kontak lengkap

### 5. Halaman Hospital Profile (hospital-profile.php)
- Tentang rumah sakit
- Statistik (50+ dokter, 200+ tempat tidur, dll)
- Nilai-nilai rumah sakit
- Penghargaan dan sertifikasi
- Timeline sejarah rumah sakit
- Call to action

### 6. Halaman User Profile (profile.php)
- Informasi pribadi user
- Tab navigation (Ringkasan, Janji Temu, Riwayat Medis, Pengaturan)
- Daftar appointment upcoming dan completed
- Medical records history
- Quick actions
- Settings dan notifikasi

## 🛠️ Teknologi yang Digunakan

- **PHP** - Server-side scripting
- **HTML5** - Markup
- **CSS3** - Styling
- **Tailwind CSS v4.1** - Utility-first CSS framework (via CDN)
- **Vanilla JavaScript** - Interaksi dan animasi
- **Lucide Icons** - Icon library

## 📁 Struktur Folder

```
TR_PW/
├── includes/
│   ├── header.php          # Header dengan navigation
│   └── footer.php          # Footer dengan social media links
├── css/
│   └── styles.css          # Global CSS dan animasi
├── js/
│   └── main.js             # JavaScript utama untuk interaksi
├── assets/
│   └── (gambar/logo)       # Folder untuk assets
├── index.php               # Halaman landing
├── login.php               # Halaman login
├── register.php            # Halaman register
├── doctors.php             # Halaman daftar dokter
├── hospital-profile.php    # Halaman profil rumah sakit
├── profile.php             # Halaman profil user
└── README.md               # Dokumentasi
```

## 🎨 Fitur Styling

### Animasi
- Fade in animations (up, left, right)
- Scale animations
- Hover effects
- Card hover dengan shadow
- Image zoom on hover
- Smooth scroll
- Progress bar scroll indicator

### Komponen UI
- Header dengan dropdown menu
- Mobile responsive navigation
- Modal untuk detail dokter
- Tab navigation
- Form dengan validasi
- Toast notifications
- Loading spinner
- Status badges
- Cards dengan hover effects

### Warna Utama
- Primary: `#00c652` (Green)
- Primary Hover: `#00b349`
- Secondary: `#2d4d52` (Dark Teal)
- Accent: Pink/Red gradient untuk facilities

## 🚀 Cara Menggunakan

### 1. Persiapan
Pastikan Anda memiliki:
- Web server (Apache/Nginx)
- PHP 7.4 atau lebih tinggi
- Browser modern

### 2. Instalasi

```bash
# Clone atau download project
# Letakkan di folder htdocs (XAMPP) atau www (WAMP)

# Contoh path:
# C:\xampp\htdocs\Hospital\TR_PW
```

### 3. Konfigurasi

Tidak ada konfigurasi khusus yang diperlukan karena project ini menggunakan:
- Tailwind CSS via CDN
- Lucide Icons via CDN
- Tidak memerlukan database (menggunakan data mock)

### 4. Menjalankan

1. Start Apache server
2. Buka browser
3. Akses: `http://localhost/Hospital/TR_PW/index.php`

### 5. Navigasi Halaman

- **Home**: `index.php`
- **Login**: `login.php`
- **Register**: `register.php`
- **Doctors**: `doctors.php`
- **Hospital Profile**: `hospital-profile.php`
- **User Profile**: `profile.php` (akses via login)

## 📱 Responsive Design

Website fully responsive untuk berbagai ukuran layar:
- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

## 🔧 Customization

### Mengubah Warna
Edit file `css/styles.css` atau ubah class Tailwind:
- `bg-[#00c652]` untuk background hijau
- `text-[#00c652]` untuk text hijau

### Menambah Halaman Baru
1. Buat file PHP baru (misalnya `services.php`)
2. Include header: `<?php include 'includes/header.php'; ?>`
3. Tambahkan konten
4. Include footer: `<?php include 'includes/footer.php'; ?>`

### Menambah Dokter
Edit array `$doctors` di file `doctors.php`:
```php
$doctors = [
    [
        'id' => 7,
        'name' => 'Dr. Nama Dokter',
        'specialty' => 'Spesialisasi',
        // ... field lainnya
    ]
];
```

## 🎯 Fitur JavaScript

File `js/main.js` menyediakan:
- `initScrollProgress()` - Progress bar saat scroll
- `initMobileMenu()` - Toggle mobile menu
- `initHeaderScroll()` - Header shadow on scroll
- `initNewsletterForm()` - Newsletter subscription
- `initScrollAnimations()` - Intersection Observer untuk animasi
- `togglePassword()` - Show/hide password
- `openModal()` / `closeModal()` - Modal management
- `filterDoctors()` - Search & filter dokter
- `switchTab()` - Tab navigation
- `showToast()` - Toast notifications
- `validateEmail()` / `validatePhone()` - Form validation

## 📝 Form Validation

### Email Validation
```javascript
/^[^\s@]+@[^\s@]+\.[^\s@]+$/
```

### Phone Validation
```javascript
/^[0-9]{10,13}$/  // 10-13 digit
```

### Password
- Minimum 6 karakter untuk login
- Minimum 8 karakter untuk register

## 🎨 CSS Classes

### Animation Classes
- `.fade-in-up` - Fade in dari bawah
- `.fade-in-left` - Fade in dari kiri
- `.fade-in-right` - Fade in dari kanan
- `.scale-in` - Scale animation

### Utility Classes
- `.card-hover` - Card hover effect
- `.img-hover-zoom` - Image zoom on hover
- `.btn-hover` - Button hover effect
- `.badge-success/warning/error/info` - Status badges

## 🌐 Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Opera

## 📄 License

Project ini dibuat untuk keperluan edukasi dan pembelajaran.

## 👨‍💻 Developer

Developed by **Anak Bunda**

## 📞 Support

Untuk pertanyaan atau bantuan, silakan hubungi tim development.

---

**Note**: 
- Semua data adalah mock data (dummy)
- Tidak ada koneksi database
- Untuk production, implementasikan backend API dan database
- Tambahkan security measures (CSRF protection, input sanitization, dll)
- Implementasikan session management yang proper
- Gunakan HTTPS untuk production

## 🔜 Future Improvements

1. Integrasi dengan database MySQL
2. Implementasi session management
3. Real authentication system
4. Payment gateway integration
5. Email notification system
6. PDF report generation
7. Admin panel
8. Multilingual support

---

**Happy Coding! 🚀**
