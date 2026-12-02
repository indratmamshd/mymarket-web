 HEAD
# MyMarket

Sistem informasi perhitungan Harga Pokok Produksi (HPP) dan simulasi
keuntungan untuk pelaku UMKM. Dibuat dengan Laravel dan MySQL.

## Fitur
- Manajemen bahan baku
- Resep produk dan perhitungan HPP
- Pencatatan biaya operasional
- Rekomendasi harga jual
- Simulasi keuntungan

## Instalasi
1. Clone repo: `git clone https://github.com/indratmamshd/mymarket-web.git`
2. Masuk ke folder, lalu `composer install` dan `npm install`
3. Salin `.env.example` jadi `.env`, atur koneksi database
4. `php artisan key:generate`
5. `php artisan migrate`
6. `npm run dev` dan `php artisan serve`

## Teknologi
Laravel, MySQL, Tailwind CSS, Vite
=======
# 🛒 MyMarket
 
**Sistem informasi perhitungan Harga Pokok Produksi (HPP) dan simulasi keuntungan untuk pelaku UMKM.**
 
MyMarket membantu pemilik usaha kecil menghitung biaya produksi dengan akurat, menentukan harga jual yang tepat, dan memperkirakan keuntungan, tanpa perlu hitung manual di kertas atau spreadsheet.
 
![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?logo=tailwindcss&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?logo=vite&logoColor=white)
 
---
 
## 📌 Latar Belakang
 
Banyak pelaku UMKM menentukan harga jual berdasarkan perkiraan, sehingga margin keuntungan sering tidak jelas bahkan bisa rugi tanpa disadari. MyMarket dibuat untuk mengatasi masalah tersebut dengan menyediakan perhitungan HPP yang terstruktur, mulai dari bahan baku, resep, hingga biaya operasional.
 
## ✨ Fitur Utama
 
| Fitur | Deskripsi |
|-------|-----------|
| 🔐 **Autentikasi** | Registrasi, login, reset password, dan manajemen profil pengguna |
| 📊 **Dashboard** | Ringkasan data usaha dalam satu tampilan |
| 🥬 **Bahan Baku** | Kelola daftar bahan beserta harga dan satuannya |
| 📦 **Produk** | Kelola produk yang dijual |
| 🧾 **Resep Produk** | Atur komposisi bahan untuk setiap produk |
| 💸 **Biaya Operasional** | Catat biaya tambahan di luar bahan baku |
| 🏷️ **Penentuan Harga** | Hitung HPP dan dapatkan acuan harga jual |
| 📈 **Simulasi Keuntungan** | Perkirakan laba berdasarkan harga jual dan jumlah penjualan |
 
## 🧰 Teknologi
 
- **Backend:** Laravel (PHP)
- **Database:** MySQL
- **Frontend:** Blade, Tailwind CSS, Vite
- **Autentikasi:** Laravel Breeze
- **Testing:** PHPUnit
## 🚀 Instalasi
 
### Prasyarat
 
- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL (bisa pakai [Laragon](https://laragon.org/) atau XAMPP)
### Langkah-langkah
 
```bash
# 1. Clone repository
git clone https://github.com/indratmamshd/mymarket-web.git
cd mymarket-web
 
# 2. Install dependency
composer install
npm install
 
# 3. Salin file environment
cp .env.example .env
 
# 4. Generate application key
php artisan key:generate
```
 
Buka file `.env`, lalu sesuaikan koneksi database:
 
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mymarket
DB_USERNAME=root
DB_PASSWORD=
```
 
Buat database kosong bernama `mymarket`, lalu lanjutkan:
 
```bash
# 5. Jalankan migrasi database
php artisan migrate
 
# 6. Jalankan aplikasi (gunakan dua terminal)
npm run dev
php artisan serve
```
 
Buka **http://localhost:8000** di browser.
 
> 💡 Pengguna Laragon: letakkan project di `laragon/www`, lalu akses lewat `http://mymarket.test`.
 
## 🗂️ Struktur Project
 
```
app/
├── Http/Controllers/   # Logika tiap fitur (Ingredient, Product, Expense, dst.)
├── Http/Requests/      # Validasi input
├── Models/             # Model database
└── services/           # Logika bisnis (mis. simulasi keuntungan)
config/mymarket.php     # Konfigurasi khusus aplikasi
resources/views/        # Tampilan Blade
routes/web.php          # Routing aplikasi
```
 
## 🧪 Menjalankan Test
 
```bash
php artisan test
```
 
## 🛣️ Rencana Pengembangan
 
- [ ] Ekspor laporan ke PDF/Excel
- [ ] Grafik tren keuntungan
- [ ] Dukungan banyak usaha per akun
## 👤 Pengembang
 
**Muhammad Indratma Mashudi**
GitHub: [@indratmamshd](https://github.com/indratmamshd)
 
## 📄 Lisensi
 
Project ini dibuat untuk keperluan pembelajaran dan pengembangan UMKM.
>>>>>>> 0e8a8f7 (update README)
