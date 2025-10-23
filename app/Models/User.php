<?php

namespace App\Models;

// Tambahkan use statements berikut:
use Illuminate\Contracts\Auth\MustVerifyEmail; // Opsional, jika Anda menggunakan verifikasi email
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; // <--- PENTING: Untuk method notify()
use Laravel\Sanctum\HasApiTokens; // Opsional, jika Anda menggunakan Sanctum API tokens
use Illuminate\Auth\Passwords\CanResetPassword; // <--- PENTING: Untuk fitur reset password

use Illuminate\Database\Eloquent\Relations\BelongsTo; // Ini sudah Anda tambahkan, bagus

class User extends Authenticatable implements \Illuminate\Contracts\Auth\CanResetPassword // Implementasikan interface ini juga
{
    use HasFactory, Notifiable, CanResetPassword; // <--- PENTING: Tambahkan Notifiable dan CanResetPassword di sini

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'siswa_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the student associated with the user.
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}