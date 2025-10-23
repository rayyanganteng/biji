<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa; // Pastikan model Siswa di-import
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hapus semua user yang ada untuk memastikan tidak ada duplikasi
        // dan agar kita bisa membuat ulang dengan siswa_id yang benar
        User::truncate();

        User::create([
            'name' => 'Admin Aplikasi Biji',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'siswa_id' => null, // Admin tidak terkait langsung dengan siswa
        ]);

        // Cari siswa dengan NIS '001'. Ini harus ada karena SiswaSeeder dipanggil lebih dulu.
        $siswaUser = Siswa::where('nis', '001')->first();

        // Buat user biasa dan kaitkan dengan siswa yang ditemukan
        User::create([
            'name' => 'User Biasa Biji',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'siswa_id' => $siswaUser ? $siswaUser->id : null, // Kaitkan jika siswa ditemukan
        ]);
    }
}
