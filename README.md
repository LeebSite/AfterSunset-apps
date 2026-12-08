
# 🌇 After Sunset.idn - Sistem Manajemen Angkringan UMKM

![Laravel](https://img.shields.io/badge/Built%20With-Laravel-red)
![License](https://img.shields.io/badge/license-MIT-blue)
![Status](https://img.shields.io/badge/status-active-success)
![Version](https://img.shields.io/badge/version-2.5.0-blue)

**After Sunset** adalah sistem informasi berbasis web untuk membantu digitalisasi manajemen usaha Angkringan lokal, dikembangkan oleh tim [aftersunset.idn](https://aftersunset.idn). Sistem ini dibuat menggunakan Laravel Framework dan ditujukan untuk mendukung pelaku UMKM agar lebih modern, efisien, dan aman dalam mengelola usaha.

---

## 🚀 Fitur Utama

✅ **Manajemen Produk**
Kelola menu makanan & minuman dengan harga, kategori, dan stok.

✅ **Pencatatan Transaksi**
Pencatatan penjualan secara real-time dengan detail pesanan dan metode pembayaran.

✅ **Status Ketersediaan Menu**
Admin bisa menandai menu Tersedia atau Habis dari halaman Kelola Menu; menu yang habis tidak bisa dipesan kasir, dan penolakan juga ditegakkan di server saat pemesanan disimpan.

✅ **Dashboard Ringkasan Penjualan**
Beranda (`/beranda`) menampilkan penjualan hari ini, transaksi hari ini, penjualan bulan ini, jumlah menu & kategori, menu terlaris (5 teratas), grafik penjualan 7 hari terakhir, dan 5 pesanan terbaru. Tautan di kartu menyesuaikan role: admin diarahkan ke Keuangan/Menu, kasir ke Riwayat/Pemesanan.

✅ **Log Aktivitas Pengguna**
Sistem keamanan accountability dengan pencatatan log aktivitas lengkap (login, logout, gagal login, dll).

✅ **Multi Role**
Role-based access untuk Administrator, Kasir, dan Member dengan fitur yang berbeda-beda.

✅ **Autentikasi & Keamanan**
Dilengkapi sistem pemblokiran sementara saat login gagal berulang dan pencatatan IP.

✅ **Statistik Usaha**
Tampilan statistik transaksi dan aktivitas untuk pemilik usaha.

✅ **Responsive UI**
Antarmuka modern, responsif, dan ramah pengguna.

---

## 📊 Dashboard Beranda

Halaman `/beranda` dikelola `DashboardController` (`app/Http/Controllers/DashboardController.php`):

- **Penjualan hari ini & bulan ini** — penghasilan dihitung dari `SUM(detail_pesanan.harga_total)`, bukan dari uang dibayar (uang dibayar termasuk kembalian, jadi bukan penghasilan). Rumus yang sama dipakai laporan Keuangan.
- **Menu terlaris** — 5 menu dengan jumlah terjual terbanyak, beserta total penjualannya.
- **Penjualan 7 hari terakhir** — grafik batang per hari; hari tanpa transaksi tampil 0.
- **Pesanan terbaru** — 5 pesanan terakhir beserta isi dan totalnya.
- Beranda hanya bisa dibuka setelah login; tamu dialihkan ke `/login` (diuji di `tests/Feature/DashboardTest.php`).

---

## 🍽️ Status Ketersediaan Menu

Tabel `menu` punya kolom `tersedia` (boolean, default `true`, migrasi `2026_12_08_000001_add_tersedia_to_menu_table`).

- **Kelola Menu (admin)** — kolom Status menampilkan lencana Tersedia/Habis; tombol "Tandai Habis" / "Tandai Tersedia" (`POST /menu/{menu}/toggle-tersedia`, `MenuController::toggleTersedia`) membalik status. Checkbox Tersedia juga ada di form tambah dan ubah menu.
- **Pemesanan (kasir)** — menu habis tampil dengan lencana Habis dan tombol tambah/kurang nonaktif. Kalau ada menu habis yang dipaksa masuk lewat request langsung, `PemesananController::store` menolaknya (422) dengan nama menu yang habis.

---

## 📦 Rilis 2.5.0

Rilis 8 Desember 2026 — isi sejak versi 2.0.0:

- **Upgrade Laravel 11 → 13 + PHP 8.3** dan 14 commit perbaikan bug/keamanan (password plaintext di log, double-hash password kasir, nama role, route duplikat, total Keuangan, jam kerja kasir).
- **MenuSeeder prasmanan & angkringan** — 32 menu (17 makanan, 10 minuman, 5 camilan) dalam 3 kategori.
- **LICENSE MIT** ditambahkan.
- **Dashboard ringkasan penjualan** di beranda.
- **Status ketersediaan menu** — admin bisa menandai menu Tersedia/Habis; menu habis tidak bisa dipesan.

Catatan: uji runtime di laptop (PHP 8.3+, `composer update`, `migrate`, login admin/kasir, pemesanan, Keuangan, jam kerja, dashboard) masih perlu dilakukan.

---

## 🛠️ Teknologi yang Digunakan

- Laravel 13.x
- PHP 8.3+ (disarankan 8.4/8.5)
- MySQL / MariaDB
- Tailwind CSS / Blade
- Chart.js (opsional untuk statistik)
- FontAwesome & Heroicons

---

## 📂 Struktur Proyek (Ringkasan)

```
├── app/
│   ├── Models/
│   ├── Http/Controllers/
├── resources/views/
│   ├── layouts/
│   ├── auth/
│   └── pages/
├── routes/
│   └── web.php
├── public/storage → storage/app/public (symlink)
├── database/migrations/
├── storage/logs/
└── README.md
```

---

## 🔐 Keamanan & Log Aktivitas

Sistem ini mencatat **log aktivitas pengguna** untuk keperluan audit dan investigasi:
- Login berhasil & gagal
- Logout
- Aktivitas dashboard
- Blokir otomatis setelah gagal login beberapa kali
- Informasi yang dicatat: ID user, IP address, browser, URL asal

Disimpan dalam file `log.txt` dan tabel database `activity_logs`. Password tidak pernah dicatat di log.

---

## 📦 Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/LeebSite/AfterSunset-apps.git
   cd AfterSunset-apps
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Salin file `.env` dan konfigurasi**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Buat database & migrasi**
   ```bash
   php artisan migrate --seed
   ```

5. **Buat symbolic link untuk storage**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```

---

## 👥 Kontributor

- 👨‍💻 Muhammad Ghalib Pradipa (Project Lead & Developer)
- 🌐 aftersunset.idn (UMKM & Business Owner)

---

## 📃 Lisensi

Sistem ini dirilis di bawah MIT License.

---

## ❤️ Dukungan

Jika kamu menyukai proyek ini, silakan beri ⭐️ di repository ini dan bantu UMKM lokal berkembang bersama teknologi!

---
