<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne; // Tambahkan ini

class Siswa extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'nis', 'kelas']; // Pastikan ini sudah benar

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    /**
     * Get the user associated with the student.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}