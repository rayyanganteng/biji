<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use App\Models\Nilai;

class NilaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $siswa1 = Siswa::where('nis', '001')->first();
        $siswa2 = Siswa::where('nis', '002')->first();
        $mapel1 = MataPelajaran::where('nama_mapel', 'Matematika')->first();
        $mapel2 = MataPelajaran::where('nama_mapel', 'Bahasa Indonesia')->first();

        if ($siswa1 && $mapel1) {
            Nilai::create([
                'siswa_id' => $siswa1->id,
                'mata_pelajaran_id' => $mapel1->id,
                'nilai' => 85,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2023/2024',
            ]);
        }
        if ($siswa1 && $mapel2) {
            Nilai::create([
                'siswa_id' => $siswa1->id,
                'mata_pelajaran_id' => $mapel2->id,
                'nilai' => 90,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2023/2024',
            ]);
        }
        if ($siswa2 && $mapel1) {
            Nilai::create([
                'siswa_id' => $siswa2->id,
                'mata_pelajaran_id' => $mapel1->id,
                'nilai' => 78,
                'semester' => 'Ganjil',
                'tahun_ajaran' => '2023/2024',
            ]);
        }
    }
}