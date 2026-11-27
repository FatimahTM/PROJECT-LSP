<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah status "selesai" ke kolom enum (MySQL)
        DB::statement("ALTER TABLE orders MODIFY status ENUM('menunggu','diterima','ditolak','selesai') NOT NULL DEFAULT 'menunggu'");

        // Waktu pelanggan menekan "Konfirmasi Selesai"
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('completed_at');
        });

        DB::table('orders')->where('status', 'selesai')->update(['status' => 'diterima']);
        DB::statement("ALTER TABLE orders MODIFY status ENUM('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu'");
    }
};
