<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * $fillable — kolom yang boleh diisi via User::create()
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp',
        'role',
    ];

    /**
     * $hidden — disembunyikan saat model di-convert ke array/JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * casts() — konversi tipe data otomatis
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }
}
