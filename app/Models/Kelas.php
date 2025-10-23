<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nama_kelas',
        'wali_kelas', // Opsional, jika Anda ingin menyimpan nama wali kelas
        // tambahkan kolom lain jika diperlukan
    ];

    /**
     * Get the students for the class.
     */
    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'kelas', 'nama_kelas');
    }
}