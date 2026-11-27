# Service AC – Aplikasi Pemesanan Jasa Service AC

Aplikasi web pemesanan jasa service AC (proyek uji kompetensi Web Developer, skema 621/UMDP/XI/Q/2022).
Pelanggan mendaftar, memesan jasa, dan mengonfirmasi pembayaran. Admin memverifikasi semuanya dan mengelola pengumuman.

## Spesifikasi

| Komponen | Versi / Keterangan |
|---|---|
| Bahasa | PHP >= 8.2 |
| Framework PHP | Laravel 11 atau 12 |
| Database | MySQL 8 / MariaDB 10.6+ |
| Framework CSS | Bootstrap 5.3 (CDN) |
| Library eksternal | Bootstrap Icons, SweetAlert2 (CDN, untuk alert) |
| Version control | Git + GitHub |

## Dependensi

- PHP >= 8.2 dengan ekstensi: `pdo_mysql`, `mbstring`, `xml`, `fileinfo`, `curl`
- Composer 2
- MySQL / MariaDB
- Koneksi internet (Bootstrap & SweetAlert dimuat dari CDN)

## Instalasi

```bash
# 1. Buat project Laravel baru
composer create-project laravel/laravel ac-service
cd ac-service

# 2. Salin semua file repositori ini ke folder ac-service (timpa jika ditanya)
#    app/, database/, public/, resources/, routes/

# 3. Buat database di MySQL
mysql -u root -p -e "CREATE DATABASE ac_service CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 4. Atur .env
#    DB_CONNECTION=mysql
#    DB_HOST=127.0.0.1
#    DB_PORT=3306
#    DB_DATABASE=ac_service
#    DB_USERNAME=root
#    DB_PASSWORD=
#    APP_LOCALE=id

# 5. Migrasi + data awal, lalu link storage (untuk bukti transfer)
php artisan migrate --seed
php artisan storage:link

# 6. Jalankan
php artisan serve
```

Buka http://127.0.0.1:8000.

## Akun contoh (hasil seeder)

| Peran | Email | Password | Status |
|---|---|---|---|
| Admin | admin@acservice.test | password | diterima |
| Pelanggan | pelanggan@acservice.test | password | diterima |
| Pelanggan | calon@acservice.test | password | menunggu (untuk uji verifikasi) |

## Fitur (use case)

**Pelanggan**
- Mendaftar akun, melihat status pendaftaran (`/akun/status`), login
- Memesan jasa service (`/pesanan/buat`) dan melihat status pesanan (`/pesanan`)
- Konfirmasi pembayaran dengan unggah bukti transfer (`/pesanan/{id}/bayar`)
- Melihat pengumuman (`/pengumuman`)

**Admin**
- Login, memverifikasi pendaftaran akun, pesanan, dan pembayaran (terima/tolak)
- Mengelola pengumuman: tambah, ubah, hapus (CRUD)

**Aturan bisnis**
- Pelanggan baru berstatus `menunggu`; fitur pemesanan baru terbuka setelah admin menerima.
- Pembayaran hanya bisa diajukan untuk pesanan berstatus `diterima` dan belum ada pembayaran aktif.
- Total pesanan = harga layanan x jumlah unit.

## Cakupan ruang lingkup

| Ruang lingkup | Implementasi |
|---|---|
| Laravel | seluruh aplikasi |
| MySQL, min. 3 tabel | `users`, `services`, `orders`, `payments`, `announcements` |
| Framework CSS | Bootstrap 5 (`resources/views/layouts/app.blade.php`) |
| Library eksternal | SweetAlert2, Bootstrap Icons |
| Otentikasi | `AuthController` (register, login, logout) |
| Otorisasi | middleware `EnsureRole` (admin/pelanggan) dan `EnsureApproved` |
| CRUD | pengumuman (`Admin\AnnouncementController`), pesanan, pembayaran, pendaftaran |
| Alert saat bermasalah | SweetAlert2 untuk error validasi, kegagalan simpan (try/catch + log), halaman 403/404/500 |
| Multimedia | gambar layanan (`public/img`) dan video profil (`public/video/profil.mp4`) di beranda |
| Version control | repositori GitHub |

## Struktur database

```
users(id, name, email, password, phone, address, role[admin|pelanggan], status[menunggu|diterima|ditolak])
services(id, name, description, price, image)
orders(id, user_id -> users, service_id -> services, service_date, address, quantity, total, note, status, completed_at)
payments(id, order_id -> orders, bank_name, account_name, amount, proof, status)
announcements(id, user_id -> users, title, content)
```

## Struktur kode penting

```
app/Http/Controllers/        AuthController, HomeController, CustomerController, OrderController, PaymentController
app/Http/Controllers/Admin/  UserVerification, OrderVerification, PaymentVerification, Announcement
app/Http/Middleware/         EnsureRole, EnsureApproved
app/Models/                  User, Service, Order, Payment, Announcement
database/migrations/         tabel users (tambahan kolom), services, orders, payments, announcements
database/seeders/            DatabaseSeeder (admin, pelanggan, layanan, pengumuman)
resources/views/             layouts, auth, pelanggan, admin, errors
routes/web.php               seluruh route
```

## Alur Git (manajemen proyek)

```bash
git init
git add .
git commit -m "feat: inisialisasi proyek Laravel"
git branch -M main
git remote add origin https://github.com/<username>/ac-service.git
git push -u origin main
```

Saran commit bertahap: `feat: migrasi dan model`, `feat: otentikasi`, `feat: pemesanan`, `feat: pembayaran`, `feat: panel admin`, `docs: README`.
