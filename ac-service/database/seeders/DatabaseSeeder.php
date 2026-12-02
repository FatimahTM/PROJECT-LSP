<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Service AC',
            'email' => 'admin@acservice.test',
            'password' => 'password',
            'phone' => '081200000000',
            'address' => 'Palembang',
            'role' => 'admin',
            'status' => 'diterima',
        ]);

        User::create([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@acservice.test',
            'password' => 'password',
            'phone' => '081211111111',
            'address' => 'Jl. Contoh No. 1, Palembang',
            'role' => 'pelanggan',
            'status' => 'diterima',
        ]);

        User::create([
            'name' => 'Calon Pelanggan',
            'email' => 'calon@acservice.test',
            'password' => 'password',
            'phone' => '081222222222',
            'address' => 'Jl. Menunggu No. 2, Palembang',
            'role' => 'pelanggan',
            'status' => 'menunggu',
        ]);

        Service::insert([
            [
                'name' => 'Cuci AC',
                'description' => 'Pembersihan indoor dan outdoor unit agar dingin kembali maksimal.',
                'price' => 75000,
                'image' => 'img/cuci-ac.jpg',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Isi Freon',
                'description' => 'Pengisian freon R32/R410 lengkap dengan pengecekan kebocoran.',
                'price' => 250000,
                'image' => 'img/isi-freon.jpg',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Bongkar Pasang AC',
                'description' => 'Pemindahan atau pemasangan unit AC baru oleh teknisi berpengalaman.',
                'price' => 350000,
                'image' => 'img/bongkar-pasang.jpg',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Selamat datang di Service AC',
            'content' => 'Pendaftaran akun diverifikasi admin dalam 1x24 jam. Pembayaran dilakukan setelah pesanan diterima.',
        ]);

        $this->call(DemoDataSeeder::class);
    }
}
