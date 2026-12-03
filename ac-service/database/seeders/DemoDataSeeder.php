<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Data contoh: 10 akun pelanggan, 10 pesanan (selesai/diterima/ditolak)
 * beserta bukti bayarnya, dan 2 pengumuman.
 * Aman dijalankan berulang (tidak membuat data ganda):
 *   php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['Frida', '081300000001', 'Jl. Merdeka No. 10, Palembang'],
            ['Cio', '081300000002', 'Jl. Sudirman No. 21, Palembang'],
            ['Ivan', '081300000003', 'Jl. Kapten Rivai No. 5, Palembang'],
            ['Chandra', '081300000004', 'Jl. Demang Lebar Daun No. 8, Palembang'],
            ['Dewi', '081300000005', 'Jl. Basuki Rahmat No. 14, Palembang'],
            ['Rizky', '081300000006', 'Jl. Veteran No. 3, Palembang'],
            ['Sari', '081300000007', 'Jl. Angkatan 45 No. 17, Palembang'],
            ['Budi', '081300000008', 'Jl. Kolonel Atmo No. 9, Palembang'],
            ['Nadia', '081300000009', 'Jl. R. Sukamto No. 30, Palembang'],
            ['Yoga', '081300000010', 'Jl. Mayor Ruslan No. 12, Palembang'],
        ];

        $users = [];
        foreach ($customers as [$name, $phone, $address]) {
            $users[] = User::updateOrCreate(
                ['email' => strtolower($name).'@gmail.com'],
                [
                    'name' => $name,
                    'password' => '654321',
                    'phone' => $phone,
                    'address' => $address,
                    'role' => 'pelanggan',
                    'status' => 'diterima',
                ]
            );
        }

        $services = Service::orderBy('id')->get();
        $banks = ['BCA', 'BRI', 'Mandiri', 'BNI', 'BSI'];

        // Skenario tiap pesanan:
        //   selesai          → bayar diterima admin, pelanggan sudah konfirmasi selesai
        //   diterima+lunas   → bayar diterima admin, menunggu konfirmasi selesai pelanggan
        //   diterima+cek     → bukti bayar menunggu verifikasi admin
        //   diterima+ulang   → bukti pertama ditolak, pelanggan upload ulang (menunggu)
        //   ditolak          → pesanan ditolak admin, tanpa pembayaran
        $scenarios = [
            'selesai', 'selesai', 'selesai', 'selesai',
            'diterima+lunas', 'diterima+lunas', 'diterima+cek', 'diterima+ulang',
            'ditolak', 'ditolak',
        ];

        // Tanggal pesanan dibuat (hari yang lalu) agar grafik laporan punya tren beberapa bulan
        $daysAgo = [150, 120, 88, 55, 34, 21, 9, 4, 70, 15];

        foreach ($users as $i => $user) {
            $service = $services[$i % $services->count()];
            $quantity = ($i % 3) + 1;
            $total = $service->price * $quantity;
            $scenario = $scenarios[$i];
            $isDone = $scenario === 'selesai';
            $createdAt = now()->subDays($daysAgo[$i])->setTime(9 + $i % 8, 15);

            // Pesanan selesai dikerjakan 3 hari setelah dipesan, sisanya dijadwalkan ke depan
            $serviceDate = $isDone ? $createdAt->copy()->addDays(3) : now()->addDays($i - 3);

            $order = Order::updateOrCreate(
                ['user_id' => $user->id, 'note' => 'Data contoh #'.($i + 1)],
                [
                    'service_id' => $service->id,
                    'service_date' => $serviceDate->toDateString(),
                    'address' => $user->address,
                    'quantity' => $quantity,
                    'total' => $total,
                    'status' => $isDone ? 'selesai' : explode('+', $scenario)[0],
                    'completed_at' => $isDone ? $serviceDate->copy()->setTime(16, 0) : null,
                ]
            );

            $this->backdate($order, $createdAt);

            // Susun ulang pembayaran pesanan contoh agar sesuai skenario
            $order->payments()->delete();

            $paymentStatuses = match ($scenario) {
                'selesai', 'diterima+lunas' => ['diterima'],
                'diterima+cek' => ['menunggu'],
                'diterima+ulang' => ['ditolak', 'menunggu'],
                default => [],
            };

            foreach ($paymentStatuses as $n => $paymentStatus) {
                $bank = $banks[$i % count($banks)];
                $proof = $this->makeProof($i + 1, $n + 1, $bank, $user->name, $total);

                $payment = $order->payments()->create([
                    'bank_name' => $bank,
                    'account_name' => $user->name,
                    'amount' => $total,
                    'proof' => $proof,
                    'status' => $paymentStatus,
                ]);

                // Dibayar 1 hari setelah pesan (upload ulang 2 hari setelahnya)
                $this->backdate($payment, $createdAt->copy()->addDays(1 + $n * 2)->addHours(2));
            }
        }

        $admin = User::where('role', 'admin')->first();

        Announcement::firstOrCreate(
            ['title' => 'Promo Diskon Cuci AC 20%'],
            [
                'user_id' => $admin->id,
                'content' => 'Dapatkan diskon 20% untuk layanan Cuci AC selama bulan Desember. '
                    .'Berlaku untuk semua pelanggan terdaftar, minimal 2 unit AC per pesanan.',
            ]
        );

        Announcement::firstOrCreate(
            ['title' => 'Libur Natal dan Tahun Baru'],
            [
                'user_id' => $admin->id,
                'content' => 'Layanan Service AC libur pada 24–26 Desember dan 31 Desember–1 Januari. '
                    .'Pesanan pada tanggal tersebut akan dijadwalkan ulang. Selamat Natal dan Tahun Baru!',
            ]
        );

        $this->seedDashboardAnnouncements($admin);
    }

    /**
     * 5 pengumuman terbaru untuk dashboard: 3 bergambar, 2 tanpa gambar.
     * Gambar disalin dari public/img ke storage/app/public/pengumuman.
     */
    private function seedDashboardAnnouncements(User $admin): void
    {
        $items = [
            // [judul, isi, gambar di public/img atau null]
            ['Promo Cuci AC Akhir Tahun',
                'Cuci AC sekarang lebih hemat! Pesan layanan Cuci AC sebelum 31 Desember dan dapatkan '
                .'pengecekan kondisi unit secara gratis. Kuota teknisi terbatas setiap harinya.',
                'cuci-ac.jpg'],
            ['Jam Operasional Teknisi',
                'Teknisi melayani kunjungan setiap Senin–Sabtu pukul 08.00–17.00 WIB. '
                .'Pesanan yang masuk pada hari Minggu akan diproses pada hari kerja berikutnya.',
                null],
            ['AC Kurang Dingin? Cek Freon Sekarang',
                'AC yang hanya mengeluarkan angin atau kurang dingin bisa jadi tanda freon berkurang. '
                .'Pesan layanan Isi Freon agar teknisi kami memeriksa dan mengisi ulang sesuai kebutuhan.',
                'isi-freon.jpg'],
            ['Tips Hemat Listrik Saat Memakai AC',
                'Atur suhu AC di 24–26°C, tutup pintu dan jendela saat AC menyala, dan bersihkan filter '
                .'secara rutin minimal sebulan sekali agar AC bekerja lebih ringan dan tagihan listrik lebih hemat.',
                null],
            ['Layanan Bongkar Pasang untuk Pindahan',
                'Pindah rumah atau kantor? Serahkan pembongkaran dan pemasangan AC kepada teknisi kami '
                .'agar unit tetap aman, pipa tidak bocor, dan AC langsung dingin di tempat baru.',
                'bongkar-pasang.jpg'],
        ];

        foreach ($items as $i => [$title, $content, $image]) {
            $announcement = Announcement::firstOrCreate(
                ['title' => $title],
                ['user_id' => $admin->id, 'content' => $content, 'image' => $image ? $this->copyAnnouncementImage($image) : null]
            );

            // Urutkan selang-seling: bergambar, tanpa gambar, ... (item pertama paling baru)
            if ($announcement->wasRecentlyCreated) {
                $this->backdate($announcement, now()->subMinutes($i + 1));
            }
        }
    }

    /** Salin gambar dari public/img ke disk public, kembalikan path-nya. */
    private function copyAnnouncementImage(string $file): string
    {
        $path = 'pengumuman/contoh-'.$file;

        if (! Storage::disk('public')->exists($path)) {
            Storage::disk('public')->put($path, file_get_contents(public_path('img/'.$file)));
        }

        return $path;
    }

    /** Ubah created_at/updated_at tanpa memicu timestamp otomatis. */
    private function backdate(\Illuminate\Database\Eloquent\Model $model, \DateTimeInterface $at): void
    {
        $model->timestamps = false;
        $model->forceFill(['created_at' => $at, 'updated_at' => $at])->save();
        $model->timestamps = true;
    }

    /**
     * Buat gambar bukti transfer sederhana di storage/app/public/bukti-bayar
     * dan kembalikan path-nya (format sama seperti upload asli).
     */
    private function makeProof(int $order, int $attempt, string $bank, string $name, int $amount): string
    {
        $path = "bukti-bayar/contoh-{$order}-{$attempt}.png";

        if (function_exists('imagecreatetruecolor')) {
            $img = imagecreatetruecolor(420, 260);
            $white = imagecolorallocate($img, 255, 255, 255);
            $blue = imagecolorallocate($img, 13, 110, 253);
            $dark = imagecolorallocate($img, 33, 37, 41);
            $green = imagecolorallocate($img, 25, 135, 84);

            imagefilledrectangle($img, 0, 0, 420, 260, $white);
            imagefilledrectangle($img, 0, 0, 420, 50, $blue);
            imagestring($img, 5, 20, 17, "BUKTI TRANSFER - {$bank}", $white);

            $lines = [
                'Tanggal  : '.now()->format('d-m-Y H:i'),
                'Dari     : '.$name,
                'Ke       : Service AC (1234567890)',
                'Nominal  : Rp '.number_format($amount, 0, ',', '.'),
                'Ref      : TRX'.str_pad((string) ($order * 10 + $attempt), 8, '0', STR_PAD_LEFT),
            ];
            foreach ($lines as $k => $line) {
                imagestring($img, 4, 20, 70 + $k * 26, $line, $dark);
            }
            imagestring($img, 5, 20, 220, 'TRANSAKSI BERHASIL', $green);

            ob_start();
            imagepng($img);
            $png = ob_get_clean();
        } else {
            // Cadangan jika ekstensi GD tidak aktif: gambar 1x1 piksel
            $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        }

        Storage::disk('public')->put($path, $png);

        return $path;
    }
}
