<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';
    protected $fillable = [
        'nama_lengkap',
        'jabatan',
        'pendidikan_terakhir',
        'tugas_kelas',
        'urutan',
        'foto_path',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];
}