<div align="center">

# 🌇 AfterSunset.idn

### Sistem Manajemen Angkringan UMKM

**Matahari boleh terbenam, tapi angkringan baru mulai hidup.**
AfterSunset membantu usaha angkringan mengelola menu, pesanan kasir, dan penjualan harian dalam satu aplikasi web yang rapi, cepat, dan mudah dipakai.

[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Versi 2.5.0](https://img.shields.io/badge/Versi-2.5.0-2563EB?style=for-the-badge)](https://github.com/LeebSite/AfterSunset-apps)
[![Lisensi MIT](https://img.shields.io/badge/Lisensi-MIT-22C55E?style=for-the-badge)](LICENSE)
[![CI](https://github.com/LeebSite/AfterSunset-apps/actions/workflows/ci.yml/badge.svg)](https://github.com/LeebSite/AfterSunset-apps/actions/workflows/ci.yml)

</div>

---

## 🍢 Kenapa AfterSunset?

Angkringan itu sederhana di permukaan: gerobak, bangku panjang, nasi kucing, gorengan, dan kopi yang terus diseduh. Di baliknya, pemilik tetap harus tahu menu apa yang masih tersedia, berapa penjualan hari ini, siapa kasir yang bertugas, dan apakah catatan transaksi bisa dipercaya.

AfterSunset merapikan pekerjaan belakang layar itu. Admin mengelola menu dan keuangan, kasir mencatat pesanan tanpa ribet, dan pemilik bisa melihat ringkasan usaha langsung dari beranda. Dikembangkan untuk [aftersunset.idn](https://aftersunset.idn), sistem ini membantu UMKM lokal naik kelas secara digital tanpa kehilangan kesederhanaan khas angkringan.

---

## ✨ Sorotan Keunggulan

- 📊 **Dashboard penjualan yang langsung menjawab pertanyaan pemilik.** Penjualan hari ini, bulan ini, menu terlaris, grafik 7 hari, dan pesanan terbaru tampil dalam satu halaman.
- 🍽️ **Status menu Tersedia atau Habis yang ditegakkan server.** Menu habis tidak hanya disembunyikan di tampilan, pesanan yang dipaksakan lewat request langsung juga ditolak server.
- 🕵️ **Log aktivitas untuk akuntabilitas.** Login, logout, gagal login, dan aktivitas penting tercatat lengkap dengan IP dan browser, tanpa pernah mencatat password.
- 👥 **Multi role yang jelas.** Administrator, Kasir, dan Member punya akses berbeda sesuai tugasnya, tautan di dashboard pun menyesuaikan role.

---

## 🚀 Fitur Utama

| Fitur | Kegunaan |
| --- | --- |
| 🍢 **Manajemen Produk** | Kelola menu makanan dan minuman lengkap dengan harga, kategori, dan stok. |
| 🧾 **Pencatatan Transaksi** | Catat penjualan secara real-time dengan detail pesanan dan metode pembayaran. |
| 🍽️ **Status Ketersediaan Menu** | Admin menandai menu Tersedia atau Habis dari Kelola Menu, menu habis tidak bisa dipesan kasir dan penolakannya ditegakkan di server. |
| 📊 **Dashboard Ringkasan Penjualan** | Beranda `/beranda` menampilkan penjualan hari ini dan bulan ini, transaksi hari ini, jumlah menu dan kategori, 5 menu terlaris, grafik 7 hari terakhir, serta 5 pesanan terbaru. |
| 🕵️ **Log Aktivitas Pengguna** | Pencatatan log aktivitas lengkap untuk audit, mencakup login, logout, dan gagal login. |
| 👥 **Multi Role** | Akses berbasis role untuk Administrator, Kasir, dan Member dengan fitur yang berbeda-beda. |
| 🔐 **Autentikasi dan Keamanan** | Pemblokiran sementara saat login gagal berulang, lengkap dengan pencatatan IP. |
| 📈 **Statistik Usaha** | Tampilan statistik transaksi dan aktivitas untuk pemilik usaha. |
| 📱 **Responsive UI** | Antarmuka modern, responsif, dan ramah pengguna di berbagai perangkat. |

Tautan di kartu dashboard menyesuaikan role: admin diarahkan ke Keuangan atau Menu, kasir ke Riwayat atau Pemesanan.

---

## 📊 Dashboard Beranda

Halaman `/beranda` dikelola `DashboardController` (`app/Http/Controllers/DashboardController.php`):

- **Penjualan hari ini dan bulan ini**: penghasilan dihitung dari `SUM(detail_pesanan.harga_total)`, bukan dari uang dibayar (uang dibayar termasuk kembalian, jadi bukan penghasilan). Rumus yang sama dipakai laporan Keuangan.
- **Menu terlaris**: 5 menu dengan jumlah terjual terbanyak, beserta total penjualannya.
- **Penjualan 7 hari terakhir**: grafik batang per hari, hari tanpa transaksi tampil 0.
- **Pesanan terbaru**: 5 pesanan terakhir beserta isi dan totalnya.
- Beranda hanya bisa dibuka setelah login, tamu dialihkan ke `/login` (diuji di `tests/Feature/DashboardTest.php`).

---

## 🍽️ Status Ketersediaan Menu

Tabel `menu` punya kolom `tersedia` (boolean, default `true`, migrasi `2026_12_08_000001_add_tersedia_to_menu_table`).

- **Kelola Menu (admin)**: kolom Status menampilkan lencana Tersedia atau Habis, tombol "Tandai Habis" dan "Tandai Tersedia" (`POST /menu/{menu}/toggle-tersedia`, `MenuController::toggleTersedia`) membalik status. Checkbox Tersedia juga ada di form tambah dan ubah menu.
- **Pemesanan (kasir)**: menu habis tampil dengan lencana Habis dan tombol tambah atau kurang nonaktif. Kalau ada menu habis yang dipaksa masuk lewat request langsung, `PemesananController::store` menolaknya (422) dengan nama menu yang habis.

---

## 📦 Rilis 2.5.0

Rilis 8 Desember 2026, isi sejak versi 2.0.0:

- **Upgrade Laravel 11 ke 13 dan PHP 8.3**, plus 14 commit perbaikan bug dan keamanan (password plaintext di log, double-hash password kasir, nama role, route duplikat, total Keuangan, jam kerja kasir).
- **MenuSeeder prasmanan dan angkringan**: 32 menu (17 makanan, 10 minuman, 5 camilan) dalam 3 kategori.
- **LICENSE MIT** ditambahkan.
- **Dashboard ringkasan penjualan** di beranda.
- **Status ketersediaan menu**: admin bisa menandai menu Tersedia atau Habis, menu habis tidak bisa dipesan.

CI hijau di GitHub Actions sejak 17 Desember 2026, test dan smoke halaman utama lolos, lihat badge CI di atas.

---

## 🛠️ Teknologi yang Digunakan

- Laravel 13.x
- PHP 8.3+ (disarankan 8.4/8.5)
- MySQL / MariaDB
- Tailwind CSS / Blade
- Chart.js (opsional untuk statistik)
- FontAwesome dan Heroicons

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

## 🔐 Keamanan dan Log Aktivitas

Sistem ini mencatat **log aktivitas pengguna** untuk keperluan audit dan investigasi:

- Login berhasil dan gagal
- Logout
- Aktivitas dashboard
- Blokir otomatis setelah gagal login beberapa kali
- Informasi yang dicatat: ID user, IP address, browser, URL asal

Disimpan dalam file `log.txt` dan tabel database `activity_logs`. Password tidak pernah dicatat di log.

---

## ⚙️ Instalasi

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

4. **Buat database dan migrasi**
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

## 🧪 Menjalankan Test

```bash
php artisan test
```

---

## ⚠️ Batasan

- Aplikasi internal satu UMKM, belum disiapkan multi-tenant atau deployment publik.
- Uji manual alur kasir di perangkat usaha tetap disarankan sebelum dipakai harian.

---

## 👥 Kontributor

- 👨‍💻 Muhammad Ghalib Pradipa (Project Lead dan Developer)
- 🌐 aftersunset.idn (UMKM dan Business Owner)

---

## 📃 Lisensi

Sistem ini dirilis di bawah MIT License.

---

<div align="center">

## ❤️ Dukungan

Jika kamu menyukai proyek ini, silakan beri ⭐ di repository ini dan bantu UMKM lokal berkembang bersama teknologi.

**Selamat berjualan, semoga angkringannya ramai sampai larut malam.** 🌙

</div>
