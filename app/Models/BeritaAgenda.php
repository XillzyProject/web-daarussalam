<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeritaAgenda extends Model
{
    use HasFactory;

    protected $table = 'berita_agenda';
    protected $fillable = [
        'jenis',
        'judul',
        'slug',
        'ringkasan',
        'isi_konten',
        'tanggal_kegiatan',
        'gambar_path',
        'is_published',
        'user_id',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'tanggal_kegiatan' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}