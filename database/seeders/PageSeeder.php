<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 
// ...
class PageSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pages')->insert([
            [
                'title' => 'Selamat Datang', 
                'slug' => 'beranda', 
                'content' => 'Di Komisi Informasi Provinsi Kalimantan Selatan', 
                'hero_image' => null, // <-- Sudah ada
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tentang',
                'slug' => 'tentang',
                'content' => '<p>Silakan isi konten "Tentang" di sini melalui admin panel.</p>',
                'hero_image' => null, // <-- TAMBAHKAN INI
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Visi & Misi',
                'slug' => 'visi-misi',
                'content' => '<h1>Visi</h1><p>Isi Visi...</p><h1>Misi</h1><p>Isi Misi...</p>',
                'hero_image' => null, // <-- TAMBAHKAN INI
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // ... (Tambahkan 'hero_image' => null pada semua array data hingga baris ke-5)
            // ...
            [
                'title' => 'Struktur Komisioner KI Kalsel',
                'slug' => 'struktur-komisioner',
                'content' => '<p>Konten untuk halaman ini akan diambil dari tabel Commissioners.</p>',
                'hero_image' => null, // <-- TAMBAHKAN INI
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}