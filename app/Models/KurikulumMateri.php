<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KurikulumMateri extends Model
{
    use HasFactory;

    protected $table = 'kurikulum_materi';
    protected $fillable = [
        'kategori',
        'judul',
        'deskripsi',
        'jadwal_atau_usia',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];
}