# Pet Hotel 

Pet Hotel adalah Aplikasi web manajemen penitipan hewan peliharaan dan layanan grooming berbasis Laravel.

Aplikasi ini dirancang untuk mempermudah proses pengelolaan layanan penitipan hewan peliharaan secara digital. 

## Deskripsi Aplikasi
Sistem ini dirancang untuk membantu pengelolaan data pemilik, data hewan, serta revervasi penitipan hewan dalam satu aplikasi. Dengan adanya sistem ini, pengelolaan informasi diharapkan menjadi lebih mudah, terstruktur, dan efisien.

## Fitur Utama
1. **LOGIN**: digunakan untuk masuk ke dalam sistem sesuai dengan akun pengguna (`admin` dan `pengasuh`).
2. **DASHBOARD**: sebagai tampilan halaman utama aplikasi setelah pengguna berhasil login.
3. **DATA PEMILIK**: digunakan untuk mengelola informasi pemilik hewan.
4. **DATA HEWAN**: digunakan untuk mengelola informasi hewan peliharaan.
5. **RESERVASI**: digunakan untuk mengelola data pemesanan atau penitipan hewan.
6. **CHECKOUT**: digunakan untuk mengakses proses checkout reservasi.

## Teknologi
PHP 8.2+, Laravel 11/12, Blade, Bootstrap 5.3 (CDN, butuh internet), MySQL/MariaDB, Laragon.

## Instalasi di Laragon (Windows)
1. Buat proyek Laravel baru:
   ```bat
   cd C:\laragon\www
   composer create-project laravel/laravel pethotel
   ```
2. Salin **isi** folder `pethotel/` dari ZIP (app, database, lang, resources, routes, tests, README.md, .env.example, .gitignore) ke `C:\laragon\www\pethotel`, pilih *Replace/Timpa* semua file.
3. Edit `.env` (jangan di-copy mentah dari `.env.example` jika sudah ada `.env`; cukup samakan baris berikut):
   ```env
   APP_URL=http://pethotel.test
   APP_TIMEZONE=Asia/Jakarta
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=en
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pethotel
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat database `pethotel` (HeidiSQL / phpMyAdmin, collation `utf8mb4_unicode_ci`).
5. Jalankan:
   ```bat
   php artisan key:generate
   php artisan optimize:clear
   php artisan migrate:fresh --seed
   ```
6. Buka `http://pethotel.test` (atau `php artisan serve` lalu `http://127.0.0.1:8000`).

### Akun Demo
| Peran | Email | Password |
|---|---|---|
| Admin | `admin@pethotel.test` | `password` |
| Pengasuh | `pengasuh@pethotel.test` | `password` |

## Struktur & Relasi Database
- `users` (1) — (N) `reservasi_penitipan` (petugas yang menginput)
- `pemilik_hewan` (1) — (N) `hewan`
- `hewan` (1) — (N) `reservasi_penitipan`

## Anggota Kelompok
- **Nama Anggota 1:** Muhammad Yakhsan Raditya (10124007)
- **Nama Anggota 2:** Arkanggella Mawia Faan/Sasior (10124040)

## Riwayat Versi
- **1.0** - Rilis awal aplikasi PetHotel

## Lisensi
Aplikasi ini dikembangkan untuk memenuhi tugas mata kuliah Penerapan Teknologi Internet dosen pengampu Donny Reza M.Kom menggunakan Laravel.