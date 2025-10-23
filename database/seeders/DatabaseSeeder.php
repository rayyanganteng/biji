<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // PASTIKAN SiswaSeeder DIPANGGIL SEBELUM AdminUserSeeder
            SiswaSeeder::class,
            MataPelajaranSeeder::class, // Ini juga bisa di mana saja sebelum NilaiSeeder
            AdminUserSeeder::class,
            NilaiSeeder::class, // NilaiSeeder harus setelah SiswaSeeder dan MataPelajaranSeeder
        ]);
    }
}
