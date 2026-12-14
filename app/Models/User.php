<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'peran',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'peran' => 'string',
    ];

    public function beritaAgenda()
    {
        return $this->hasMany(BeritaAgenda::class, 'user_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(PembayaranPpdb::class, 'user_id');
    }

    public function verifiedPendaftaran()
    {
        return $this->hasMany(PendaftaranSiswa::class, 'verified_by');
    }

    public function approvedPendaftaran()
    {
        return $this->hasMany(PendaftaranSiswa::class, 'approved_by');
    }

    public function isAdmin(): bool
    {
        return $this->peran === 'admin';
    }

    public function isKepsek(): bool
    {
        return $this->peran === 'kepsek';
    }
}