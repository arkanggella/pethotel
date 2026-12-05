# Pet Hotel & Grooming

Aplikasi web manajemen penitipan hewan peliharaan (Pet Hotel) dan layanan grooming berbasis Laravel.

## Fitur Utama
- **Login & Logout** (session Laravel) dengan dua peran: `admin` dan `pengasuh`.
- **Halaman utama `/`**: otomatis ke Dashboard (sudah login) atau Login (belum login).
- **CRUD Pemilik, Hewan, Reservasi** lengkap dengan validasi (pesan error Bahasa Indonesia), pencarian, dan pagination.
- **Reservasi**: validasi bentrok nomor kandang, total biaya otomatis (`tarif paket × jumlah malam + grooming`), filter status, check-out satu klik.
- **Dashboard**: jumlah pemilik, hewan, hewan menginap, jadwal check-in mendatang, perlu check-out, pendapatan.
- **Hak akses**: `admin` & `pengasuh` boleh tambah/ubah/check-out; **hanya `admin` yang boleh menghapus** (middleware `role:admin` + `Gate 'admin'`).

## Teknologi
PHP 8.2+, Laravel 11/12, Blade, Bootstrap 5.3 (CDN, butuh internet), MySQL/MariaDB.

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
