<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MataPelajaran;

class MataPelajaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan untuk menambahkan 'kode_mapel' saat membuat data
        MataPelajaran::create(['nama_mapel' => 'Matematika', 'kode_mapel' => 'MTK']);
        MataPelajaran::create(['nama_mapel' => 'Bahasa Indonesia', 'kode_mapel' => 'BIN']);
        MataPelajaran::create(['nama_mapel' => 'Fisika', 'kode_mapel' => 'FIS']);
        // Tambahkan mata pelajaran lain dengan kode unik
        MataPelajaran::create(['nama_mapel' => 'Kimia', 'kode_mapel' => 'KIM']);
        MataPelajaran::create(['nama_mapel' => 'Biologi', 'kode_mapel' => 'BIO']);
        MataPelajaran::create(['nama_mapel' => 'Sejarah', 'kode_mapel' => 'SJR']);
        MataPelajaran::create(['nama_mapel' => 'Geografi', 'kode_mapel' => 'GEO']);
        MataPelajaran::create(['nama_mapel' => 'Pendidikan Pancasila', 'kode_mapel' => 'PPKN']); // Contoh untuk Pancasila
    }
}
