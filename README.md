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
