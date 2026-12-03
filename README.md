# Service AC – Aplikasi Pemesanan Jasa Service AC

Aplikasi web pemesanan jasa service AC (proyek uji kompetensi Web Developer, skema 621/UMDP/XI/Q/2022).
Pelanggan mendaftar, memesan jasa, mengonfirmasi pembayaran, dan mengonfirmasi pekerjaan selesai. Admin memverifikasi pendaftaran, pesanan, dan pembayaran, serta mengelola pengumuman.

## Spesifikasi

| Komponen | Versi / Keterangan |
|---|---|
| Bahasa | PHP 8.3 atau lebih baru |
| Framework PHP | Laravel 13 |
| Database | MySQL 8 / MariaDB 10.6+ |
| Framework CSS | Bootstrap 5.3 (CDN) |
| Library eksternal | Bootstrap Icons, SweetAlert2 (CDN, untuk alert), Google Fonts (Inter, Poppins) |
| Version control | Git + GitHub |

## Dependensi

- PHP 8.3+ dengan ekstensi: `pdo_mysql`, `mbstring`, `xml`, `fileinfo`, `curl`
- Composer 2
- MySQL / MariaDB
- Koneksi internet (Bootstrap, SweetAlert2, dan font dimuat dari CDN)

## Instalasi

```bash
# 1. Ambil kode dari GitHub
git clone https://github.com/FatimahTM/PROJECT-LSP.git
cd PROJECT-LSP/ac-service

# 2. Pasang dependensi PHP
composer install

# 3. Buat file .env dari contoh (Windows: copy, Linux/macOS: cp)
copy .env.example .env
php artisan key:generate

# 4. Buat database di MySQL (nama sesuai DB_DATABASE di .env)
mysql -u root -p -e "CREATE DATABASE ac_service CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Migrasi + data awal, lalu link storage (untuk bukti transfer)
php artisan migrate --seed
php artisan storage:link

# 6. Jalankan
php artisan serve
```

Buka http://127.0.0.1:8000.

## Pindah komputer tanpa kehilangan data

Database tidak ikut Git, jadi data (akun, password yang sudah diganti, pesanan, pembayaran, pengumuman, bukti transfer) perlu disimpan dulu ke folder `ac-service/database/data` yang ikut di-commit.

```bash
# Di komputer lama, setiap selesai bekerja
php artisan data:export
git add . && git commit -m "update data" && git push

# Di komputer baru (setelah langkah instalasi 1-5 di atas), atau setelah git pull
php artisan data:import
```

`data:import` mengganti isi database dengan isi `database/data`. Data yang belum di-export di komputer itu akan hilang.

## Akun contoh (hasil seeder)

| Peran | Email | Password | Status |
|---|---|---|---|
| Admin | admin@acservice.test | password | diterima |
| Pelanggan | pelanggan@acservice.test | password | diterima |
| Pelanggan | calon@acservice.test | password | menunggu (untuk uji verifikasi) |

## Fitur (use case)

**Pelanggan**
- Mendaftar akun, melihat status pendaftaran (`/akun/status`), login
- Memesan jasa service (`/pesanan/buat`) dan memantau pesanan (`/pesanan`) lewat pelacak progres
- Konfirmasi pembayaran dengan unggah bukti transfer (`/pesanan/{id}/bayar`)
- Konfirmasi pekerjaan selesai setelah teknisi datang (`PATCH /pesanan/{id}/selesai`)
- Melihat pengumuman (`/pengumuman`)

**Admin**
- Login, memverifikasi pendaftaran akun, pesanan, dan pembayaran (terima/tolak)
- Ringkasan jumlah data yang perlu ditindaklanjuti di tiap halaman admin
- Mengelola pengumuman: tambah, ubah, hapus (CRUD)

**Aturan bisnis**
- Pelanggan baru berstatus `menunggu`; fitur pemesanan baru terbuka setelah admin menerima.
- Alur status pesanan: `menunggu` → `diterima` → `selesai` (atau `ditolak`).
- Pembayaran hanya bisa diajukan untuk pesanan berstatus `diterima` dan belum ada pembayaran aktif.
- Konfirmasi selesai hanya oleh pemilik pesanan, setelah pembayarannya diterima admin.
- Admin hanya bisa memverifikasi pesanan yang masih `menunggu`.
- Total pesanan = harga layanan x jumlah unit.
- Waktu disimpan dalam UTC dan ditampilkan dalam WIB.

## Cakupan ruang lingkup

| Ruang lingkup | Implementasi |
|---|---|
| Laravel | seluruh aplikasi |
| MySQL, min. 3 tabel | `users`, `services`, `orders`, `payments`, `announcements` |
| Framework CSS | Bootstrap 5 (`resources/views/layouts/app.blade.php`, `public/css/modern.css`) |
| Library eksternal | SweetAlert2, Bootstrap Icons |
| Otentikasi | `AuthController` (register, login, logout) |
| Otorisasi | middleware `EnsureRole` (admin/pelanggan) dan `EnsureApproved`; cek pemilik pesanan (403) |
| CRUD | pengumuman (`Admin\AnnouncementController`), pesanan, pembayaran, pendaftaran |
| Alert saat bermasalah | SweetAlert2 untuk error validasi, kegagalan simpan (try/catch + log), halaman 403/404/500 |
| Multimedia | foto layanan (`public/img`) dan video profil (`public/video/profil.mp4`) di beranda |
| Version control | repositori GitHub |

## Struktur database

```
users(id, name, email, password, phone, address, role[admin|pelanggan], status[menunggu|diterima|ditolak])
services(id, name, description, price, image)
orders(id, user_id -> users, service_id -> services, service_date, address, quantity, total, note,
       status[menunggu|diterima|ditolak|selesai], completed_at)
payments(id, order_id -> orders, bank_name, account_name, amount, proof, status[menunggu|diterima|ditolak])
announcements(id, user_id -> users, title, content)
```

## Struktur kode penting

```
app/Http/Controllers/        AuthController, HomeController, CustomerController, OrderController, PaymentController
app/Http/Controllers/Admin/  UserVerification, OrderVerification, PaymentVerification, Announcement
app/Http/Middleware/         EnsureRole, EnsureApproved
app/Models/                  User, Service, Order, Payment, Announcement
database/migrations/         tabel users (tambahan kolom), services, orders, payments, announcements, completed_at
database/seeders/            DatabaseSeeder (admin, pelanggan, layanan, pengumuman)
resources/views/             layouts, partials, auth, pelanggan, admin, errors
public/css/modern.css        tema tampilan
public/js/app.js             filter daftar kartu
routes/web.php               seluruh route
```

## Repositori

https://github.com/FatimahTM/PROJECT-LSP

## Dokumentasi Penggunaan AI

Pengembangan aplikasi ini dibantu AI (Claude) sebagai pendamping belajar: tanya jawab konsep, pencarian penyebab error, dan review kode. Riwayat percakapan lengkap bisa dilihat di sini:

- [Percakapan dengan Claude](https://claude.ai/share/78c4edf4-cd7d-42f7-85d3-0626a2388e0f)
