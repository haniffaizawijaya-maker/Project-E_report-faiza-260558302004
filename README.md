# E-Report — Sistem Informasi Layanan Aspirasi & Pengaduan Warga

> **Tugas Akhir Project Pemrograman Web / RPL**  
> **Nama Mahasiswa:** Hanif Faiza Wijaya  
> **NIM:** 260558302004  
> **Repository GitHub:** [https://github.com/haniffaizawijaya-maker/Project-E_report-faiza-260558302004](https://github.com/haniffaizawijaya-maker/Project-E_report-faiza-260558302004)

---

## 📌 Deskripsi Singkat Project

**E-Report** adalah platform web modern yang dirancang untuk menjembatani aspirasi, keluhan, dan pelaporan masalah fasilitas lingkungan oleh warga (seperti lampu jalan mati, kerusakan jalan, tumpukan sampah liar, dan ketertiban umum) kepada petugas/administrator lingkungan secara transparan, akuntabel, dan real-time.

Aplikasi membagi hak akses pengguna ke dalam 2 peran utama:
1. **Warga (Pelapor):**
   - Mendaftarkan akun mandiri dengan validasi identitas, kontak WhatsApp, dan alamat domisili.
   - Mengirimkan laporan pengaduan dilengkapi bukti foto dan tanggal kejadian.
   - Memantau perkembangan status penanganan laporan secara berkala (*Menunggu* → *Sedang Diproses* → *Selesai*).
   - Dapat mengedit atau membatalkan/menghapus pengaduan miliknya sendiri selama statusnya masih *Menunggu*.
   - Mengelola profil pribadi, nomor kontak, foto profil, dan kata sandi.

2. **Administrator (Petugas):**
   - Memantau ringkasan statistik laporan masuk melalui dashboard (*Total Laporan, Menunggu, Diproses, Selesai, dan Jumlah Warga Terdaftar*).
   - Menelusuri seluruh pengaduan warga dengan fitur pencarian judul / nama pelapor, filter status, dan pengurutan (*terbaru/terlama*).
   - Meninjau bukti foto dan informasi kontak detail pelapor (WhatsApp, email, domisili) untuk verifikasi lapangan.
   - Memperbarui status penanganan secara berjenjang dan bertahap (*sequential state machine*).

---

## 🚀 Fitur Utama & Keunggulan

- **Role-Based Access Control (RBAC):** Proteksi rute dan otorisasi komponen ketat antara peran Warga dan Admin menggunakan middleware dan Laravel Policy.
- **Tampilan Antarmuka Modern (Emerald & Slate Theme):** Desain visual civic tech yang elegan, responsif, dan mudah digunakan di perangkat desktop maupun smartphone.
- **Penyajian Cepat dengan Tailwind CSS CDN:** Styling dikompilasi secara instan di peramban tanpa kewajiban menjalankan background asset bundler.
- **Komponen Reaktif (Livewire):** Interaksi dinamis tanpa refresh halaman penuh pada pencarian, filter, upload foto, dan pergantian status.
- **Mesin Status Satu Arah (*State Machine*):** Mencegah lompatan status yang tidak valid atau pembalikan status secara sembarangan (`pending` → `proses` → `selesai`).
- **Keamanan Input & Sanitasi Data:**
  - Proteksi terhadap kerentanan XSS (auto-escaping HTML).
  - Rate limiting pada endpoint login dan registrasi untuk mencegah brute-force.
  - Validasi ketat format file foto (JPG, PNG, WEBP maks. 2MB).
  - Field sensitif seperti `role`, `pelapor_id`, dan `status` terlindungi dari *mass-assignment*.
- **Pengujian Otomatis Terintegrasi:** Dilengkapi dengan 38 unit & feature tests terverifikasi (181 assertions) yang mencakup seluruh skenario fungsionalitas dan otorisasi.

---

## 🛠️ Teknologi yang Digunakan

| Komponen | Spesifikasi / Library |
| :--- | :--- |
| **Framework Backend** | [Laravel 12](https://laravel.com/) |
| **Bahasa Pemrograman** | PHP 8.2+ (Teruji di PHP 8.4) |
| **Frontend Reactive Library** | [Livewire 4](https://livewire.laravel.com/) |
| **Styling & CSS** | [Tailwind CSS v4 (Browser CDN)](https://tailwindcss.com/) |
| **Tipografi** | Plus Jakarta Sans & Inter (Google Fonts) |
| **Database** | SQLite (Default pengembangan & pengujian) / MySQL |
| **Penyimpanan Berkas** | Laravel Local Public Disk (`storage/app/public`) |
| **Test Suite** | PHPUnit 11 / Laravel Testing Framework |

---

## 📁 Struktur Direktori Utama

```text
Project-E_report-faiza-260558302004/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controller autentikasi (LogoutController)
│   │   └── Middleware/      # EnsureRole middleware
│   ├── Livewire/            # Komponen reaktif Livewire
│   │   ├── Admin/           # Dashboard & manajemen pengaduan admin
│   │   ├── Auth/            # Login & Registrasi warga
│   │   └── Warga/           # Dashboard, CRUD laporan, & profil warga
│   ├── Models/              # Model Eloquent (User, Laporan)
│   ├── Policies/            # Kebijakan otorisasi data (LaporanPolicy)
│   ├── Services/            # ComplaintManager (State machine & file cleanup)
│   └── Support/             # Helper penyimpanan gambar (StoredImage)
├── config/                  # Konfigurasi aplikasi & kredensial admin (ereport.php)
├── database/
│   ├── factories/           # Factory User & Laporan untuk testing
│   ├── migrations/          # Migrasi skema database
│   └── seeders/             # AdminSeeder & DatabaseSeeder
├── public/                  # Entry point index.php & symbolic link storage
├── resources/
│   └── views/               # Layouts (app, auth), views Livewire, welcome & error pages
├── routes/
│   └── web.php              # Definisi rute aplikasi
├── storage/                 # Berkas upload foto bukti & foto profil
├── tests/
│   └── Feature/             # EReportTest (36 integration & authorization tests)
└── README.md                # Dokumentasi project
```

---

## 💻 Langkah Menjalankan Project di Komputer Lokal

Ikuti petunjuk di bawah ini untuk menginstal dan menjalankan aplikasi:

### 1. Kloning Repository
```bash
git clone https://github.com/haniffaizawijaya-maker/Project-E_report-faiza-260558302004.git
cd Project-E_report-faiza-260558302004
```

### 2. Instalasi Dependensi PHP
```bash
composer install
```

### 3. Konfigurasi Environment File
Salin template konfigurasi `.env.example` ke `.env`:
```bash
cp .env.example .env
```
Generate kunci enkripsi aplikasi:
```bash
php artisan key:generate
```

Pastikan konfigurasi admin awal pada `.env` sudah sesuai:
```env
ADMIN_EMAIL=admin@ereport.test
ADMIN_PASSWORD="Admin#Password123!"
```

### 4. Setup Database & Migrasi
Buat file SQLite (jika belum ada) dan jalankan migrasi beserta data seeder awal:
```bash
# Untuk Windows PowerShell:
if (!(Test-Path "database/database.sqlite")) { New-Item -ItemType File -Path "database/database.sqlite" }

# Untuk Linux / macOS / Git Bash:
touch database/database.sqlite
```
Jalankan migrasi dan seeder:
```bash
php artisan migrate:fresh --seed
```

### 5. Hubungkan Storage Link
Buat symbolic link direktori publik untuk menampilkan berkas foto yang diunggah warga:
```bash
php artisan storage:link
```

### 6. Jalankan Server Aplikasi
Jalankan server pengembangan Laravel:
```bash
php artisan serve
```
Buka browser dan akses portal aplikasi di:  
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

*(Catatan: Karena Tailwind CSS menggunakan CDN, Anda tidak perlu menjalankan `npm run dev` secara terpisah).*

---

## 🔑 Kredensial Akun Pengujian (Testing Credentials)

### Akun Administrator / Petugas
- **Email:** `admin@ereport.test`
- **Password:** `Admin#Password123!`
- **Fungsi:** Meninjau seluruh pengaduan warga dan mengubah status tahapan (*Menunggu* → *Sedang Diproses* → *Selesai*).

### Akun Warga
- Dapat langsung mendaftar akun baru melalui menu **Daftar Warga** di halaman utama dengan nomor WhatsApp dan alamat yang valid.

---

## 🧪 Pengujian Otomatis (Automated Testing)

Project telah dilengkapi dengan suite pengujian otomatis menyeluruh. Untuk memverifikasi integritas sistem:

```bash
php artisan test
```

Hasil verifikasi:
```text
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\EReportTest (36 tests)
   PASS  Tests\Feature\ExampleTest

  Tests:    38 passed (181 assertions)
```

---

## 📄 Lisensi & Hak Cipta

Project ini dikembangkan oleh **Hanif Faiza Wijaya (NIM: 260558302004)** untuk pemenuhan tugas akademik semester. Seluruh kode sumber dirancang dan disesuaikan secara mandiri.
