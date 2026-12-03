# Dokumentasi Perubahan: Pagination Pengumuman & Kolom Gambar

Commit: `f64d5ea` — *perbaikan pagination dan tambah kolom gambar pengumuman* (3 Desember 2026)

## Screenshot

Screenshot percakapan dan tampilan aplikasi disimpan di folder [`screenshots/`](screenshots/).

| No | File | Keterangan |
|----|------|------------|
| 1 | `screenshots/01-chat-pagination.png` | Percakapan perbaikan batas tampilan pengumuman |
| 2 | `screenshots/02-chat-kolom-gambar.png` | Percakapan penambahan kolom gambar |
| 3 | `screenshots/03-dashboard-pengumuman.png` | Hasil di halaman utama (grid 6 pengumuman) |
| 4 | `screenshots/04-admin-form-gambar.png` | Form tambah/edit pengumuman dengan gambar |

## 1. Batas tampilan pengumuman di halaman utama

- `HomeController@index` sekarang mengambil **6 pengumuman terbaru** (sebelumnya 3):
  `Announcement::latest()->take(6)->get()`.
- `welcome.blade.php`: daftar pengumuman diubah menjadi grid (`.announce-grid`) 3/2/1 kolom
  sesuai lebar layar, isi pengumuman yang panjang dipotong agar kartu sama tinggi.

## 2. Kolom gambar pada pengumuman

- **Migration** `2026_01_01_000007_add_image_to_announcements_table.php`: kolom `image`
  (string, nullable) setelah `content`.
- **Model** `Announcement`: `image` masuk `$fillable`, accessor `image_url` mengembalikan URL publik.
- **Admin `AnnouncementController`**:
  - Validasi: `nullable|image|mimes:jpg,jpeg,png,webp|max:2048` (pesan error berbahasa Indonesia).
  - `store`: gambar disimpan di disk `public`, folder `pengumuman/`.
  - `update`: bisa ganti gambar atau hapus (`remove_image`); file lama dihapus dari storage.
  - `destroy`: file gambar ikut dihapus.
- **View**:
  - `admin/announcements/create|edit`: input file + pratinjau (`_image-preview.blade.php`).
  - `admin/announcements/index`: thumbnail gambar, atau ikon megaphone bila tidak ada.
  - `pelanggan/announcements` dan `welcome`: gambar tampil, bisa diklik untuk diperbesar (`data-zoom`).
- **CSS/JS**: `public/css/modern.css` (gaya gambar & grid), `public/js/app.js` (zoom gambar).
- **Seeder** `DemoDataSeeder`: data contoh pengumuman.

## 3. Pengujian

`tests/Feature/AnnouncementImageTest.php` (9 test):
tambah tanpa/dengan gambar, tolak file bukan gambar, edit tanpa mengubah gambar,
edit menambah/mengganti/menghapus gambar, hapus pengumuman menghapus file, halaman form tampil.

## Cara menjalankan

```bash
cd ac-service
php artisan migrate
php artisan storage:link
php artisan test --filter=AnnouncementImageTest
```
