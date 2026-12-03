<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Pindah data antar komputer lewat Git.
| data:export  -> salin isi database + file upload ke database/data (ikut di-commit)
| data:import  -> isi ulang database + file upload dari database/data
*/
$dataTables = ['users', 'services', 'orders', 'payments', 'announcements'];
$dataDir = database_path('data');
$uploadDir = storage_path('app/public');

Artisan::command('data:export', function () use ($dataTables, $dataDir, $uploadDir) {
    File::ensureDirectoryExists($dataDir);

    foreach ($dataTables as $table) {
        $rows = DB::table($table)->orderBy('id')->get();
        File::put(
            "{$dataDir}/{$table}.json",
            json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
        $this->line("  {$table}: {$rows->count()} baris");
    }

    File::deleteDirectory("{$dataDir}/files");
    File::ensureDirectoryExists("{$dataDir}/files");
    foreach (File::directories($uploadDir) as $dir) {
        File::copyDirectory($dir, "{$dataDir}/files/".basename($dir));
    }
    $this->line('  file upload: '.count(File::allFiles("{$dataDir}/files")).' file');

    $this->info('Data tersimpan di database/data. Commit & push folder itu agar ikut pindah.');
})->purpose('Simpan isi database dan file upload ke database/data');

Artisan::command('data:import {--force : Jangan minta konfirmasi}', function () use ($dataTables, $dataDir, $uploadDir) {
    if (! File::exists("{$dataDir}/users.json")) {
        $this->error('Belum ada data di database/data. Jalankan php artisan data:export di komputer asal.');

        return 1;
    }

    if (! $this->option('force') && ! $this->confirm('Data di database ini akan DIGANTI dengan isi database/data. Lanjut?', true)) {
        return 0;
    }

    Schema::disableForeignKeyConstraints();
    try {
        DB::transaction(function () use ($dataTables, $dataDir) {
            foreach (array_reverse($dataTables) as $table) {
                DB::table($table)->delete();
            }
            foreach ($dataTables as $table) {
                $file = "{$dataDir}/{$table}.json";
                $rows = File::exists($file) ? json_decode(File::get($file), true) : [];
                foreach (array_chunk($rows, 200) as $chunk) {
                    DB::table($table)->insert($chunk);
                }
                $this->line("  {$table}: ".count($rows).' baris');
            }
        });
    } finally {
        Schema::enableForeignKeyConstraints();
    }

    if (File::isDirectory("{$dataDir}/files")) {
        foreach (File::directories("{$dataDir}/files") as $dir) {
            File::copyDirectory($dir, "{$uploadDir}/".basename($dir));
        }
    }

    $this->info('Data berhasil dimuat. Login memakai password terakhir dari komputer asal.');
})->purpose('Muat isi database dan file upload dari database/data');
