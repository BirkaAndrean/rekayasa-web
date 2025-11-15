<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi secara mass-assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi (misalnya ke JSON).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting otomatis untuk atribut tertentu.
     *
     * Catatan:
     * - "email_verified_at" dikonversi ke tipe datetime otomatis.
     * - "password" tidak perlu di-cast ke 'hashed' kalau kita sudah melakukan
     *   `Hash::make()` secara manual di controller (lebih aman & kompatibel).
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
