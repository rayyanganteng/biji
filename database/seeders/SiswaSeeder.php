<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Siswa::create([
            'nama' => 'Budi Santoso',
            'nis' => '001', // Ini NIS yang akan dikaitkan dengan user biasa
            'kelas' => 'XII IPA 1',
        ]);

        Siswa::create([
            'nama' => 'Siti Aminah',
            'nis' => '002',
            'kelas' => 'XII IPS 2',
        ]);

        Siswa::create([
            'nama' => 'Joko Susilo',
            'nis' => '003',
            'kelas' => 'XI IPA 3',
        ]);

        // Tambahkan lebih banyak siswa jika diperlukan
    }
}
