# 🏟️ Sport Center — Sistem Booking Lapangan Olahraga

Aplikasi web sistem reservasi lapangan olahraga berbasis **CodeIgniter 4** dan **Bootstrap 5**. Mendukung booking lapangan Futsal, Badminton, dan Mini Soccer dengan sistem pembayaran dan verifikasi admin.

---

## ✨ Fitur

### 👤 User (Publik)
- Landing page modern
- Booking lapangan tanpa perlu login
- Pilih slot waktu real-time (sistem warna seperti tiket bioskop)
- Halaman pembayaran (Transfer Bank / QRIS)
- Upload bukti transfer
- Countdown timer batas waktu pembayaran
- Cek status booking by kode booking
- Batalkan booking sendiri dengan refund policy H-1

### 🔧 Admin
- Dashboard dengan statistik & grafik
- Kelola lapangan (CRUD)
- Kelola booking (konfirmasi / tolak / batalkan)
- Lihat bukti transfer
- Tandai refund selesai
- Jadwal lapangan (tampilan kalender & tabel)
- Riwayat booking dengan filter + export PDF & Excel
- Notifikasi email otomatis

### ⚙️ Sistem
- Anti double booking
- Auto cancel jika melewati deadline pembayaran (24 jam)
- Refund policy H-1
- Notifikasi email (booking dibuat, dikonfirmasi, ditolak, dibatalkan)

---

## 🔄 Alur Booking

```
User isi form → Pilih lapangan & slot waktu
      ↓
Booking dibuat → Status: Menunggu Pembayaran
      ↓
User transfer → Upload bukti
      ↓
Status: Menunggu Verifikasi
      ↓
Admin verifikasi bukti transfer
      ↓
Dikonfirmasi ✅  atau  Ditolak ❌ (upload ulang)
```

---

## 📋 Status Booking

| Status | Keterangan |
|--------|------------|
| Menunggu Pembayaran | Booking dibuat, belum bayar |
| Menunggu Verifikasi | Bukti sudah diupload |
| Dikonfirmasi | Pembayaran terverifikasi |
| Ditolak | Bukti tidak valid, bisa upload ulang |
| Dibatalkan - Refund | Dibatalkan ≥ H-1, uang dikembalikan |
| Dibatalkan - No Refund | Dibatalkan < H-1 |
| Dibatalkan | Belum bayar, langsung batal |

---

## 🛠️ Teknologi

- **Backend:** CodeIgniter 4 (PHP 8.2)
- **Frontend:** Bootstrap 5, Bootstrap Icons
- **Database:** MySQL
- **Kalender:** FullCalendar v6
- **Email:** SMTP (Gmail)

---

## 🚀 Instalasi

### 1. Clone repository
```bash
git clone https://github.com/Fajri-code/olahraga_ci4.git
cd olahraga_ci4
```

### 2. Install dependencies
```bash
composer install
```

### 3. Setup environment
```bash
cp env .env
```
Edit file `.env`:
```
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost/olahraga_ci4/public/'

database.default.hostname = localhost
database.default.database = db_olahraga
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi

SMTP_HOST = smtp.gmail.com
SMTP_USER = emailkamu@gmail.com
SMTP_PASS = app-password-gmail
SMTP_PORT = 587
```

### 4. Buat database
```bash
# Buat database db_olahraga di phpMyAdmin
# Lalu jalankan migration
php spark migrate
```

### 5. Import data lapangan
Jalankan SQL berikut di phpMyAdmin:
```sql
INSERT INTO lapangan (nama_lapangan, jenis_olahraga, harga_per_jam, status, created_at, updated_at) VALUES
('Futsal A - Premium',              'Futsal',      200000, 'Tersedia', NOW(), NOW()),
('Futsal B - Standard',             'Futsal',      150000, 'Tersedia', NOW(), NOW()),
('Futsal C - Economy',              'Futsal',      120000, 'Tersedia', NOW(), NOW()),
('Badminton Court A - VIP',         'Badminton',    75000, 'Tersedia', NOW(), NOW()),
('Badminton Court B - Premium',     'Badminton',    65000, 'Tersedia', NOW(), NOW()),
('Badminton Court C - Standard',    'Badminton',    60000, 'Tersedia', NOW(), NOW()),
('Badminton Court D - Standard',    'Badminton',    60000, 'Tersedia', NOW(), NOW()),
('Badminton Court E - Economy',     'Badminton',    50000, 'Tersedia', NOW(), NOW()),
('Mini Soccer A - FIFA Standard',   'Mini Soccer', 350000, 'Tersedia', NOW(), NOW()),
('Mini Soccer B - Premium',         'Mini Soccer', 300000, 'Tersedia', NOW(), NOW()),
('Mini Soccer C - Standard',        'Mini Soccer', 250000, 'Tersedia', NOW(), NOW());
```

### 6. Jalankan server
```bash
php spark serve
# atau akses via XAMPP: http://localhost/olahraga_ci4/public/
```

---

## 🔐 Akses Admin

| Field | Value |
|-------|-------|
| URL | `/login` |
| Username | `admin` |
| Password | `admin123` |

---

## 📁 Struktur Project

```
olahraga_ci4/
├── app/
│   ├── Controllers/
│   │   ├── Home.php         # Landing page
│   │   ├── Booking.php      # Booking & pembayaran
│   │   ├── Admin.php        # Dashboard admin
│   │   ├── Lapangan.php     # Kelola lapangan
│   │   ├── Jadwal.php       # Jadwal & kalender
│   │   └── Riwayat.php      # Riwayat & export
│   ├── Models/
│   │   ├── BookingModel.php
│   │   └── LapanganModel.php
│   ├── Views/
│   │   ├── home/            # Landing page
│   │   ├── booking/         # Form, bayar, status
│   │   ├── dashboard/       # Admin dashboard
│   │   ├── lapangan/        # CRUD lapangan
│   │   ├── jadwal/          # Kalender jadwal
│   │   ├── riwayat/         # Riwayat & PDF
│   │   └── layout/          # Template admin
│   ├── Libraries/
│   │   └── EmailService.php # Notifikasi email
│   └── Config/
│       └── Routes.php
└── public/
    └── images/
        └── qris.png         # Gambar QRIS
```

---

## 📸 Screenshot

> Coming soon

---

## 👨‍💻 Developer

Dibuat oleh **Fajri** — BSI 2026

---

## 📄 License

MIT License
