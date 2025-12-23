<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User Admin hanya jika belum ada (Mencegah Error Duplikasi)
        $adminEmail = 'admin@kalsel.com';
        
        $admin = User::firstOrCreate(
            ['email' => $adminEmail], // Kriteria pencarian: cari berdasarkan email
            [
                'name' => 'Admin KI Kalsel',
                'password' => Hash::make('password123') // Hanya diisi jika user baru dibuat
            ]
        );
        
        // 2. Panggil Seeder Halaman (PageSeeder)
        // Seeder ini akan memastikan data halaman statis Anda dimasukkan.
        $this->call([
            PageSeeder::class,
        ]);
    }
}