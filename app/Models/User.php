<?php

namespace App\Models;

// Menggunakan Authenticatable agar mendukung sistem Auth::attempt
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // 🎯 KUNCI UTAMA: Beritahu Laravel kalau primary key kamu adalah id_user
    protected $primaryKey = 'id_user';

    // Pastikan nama tabelnya sudah sesuai dengan di phpMyAdmin
    protected $table = 'users';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignable).
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'phone',
        'avatar',
    ];

    /**
     * Atribut yang harus disembunyikan saat serialisasi.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
}