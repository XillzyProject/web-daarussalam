<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    use HasFactory;

    protected $table = 'profil_sekolah';
    protected $fillable = [
        'nama_sekolah',
        'nsm',
        'npsn',
        'akreditasi',
        'alamat',
        'visi',
        'misi',
        'sejarah',
        'no_telepon',
        'email',
        'jam_operasional',
    ];

    public static function getProfil(): self
    {
        return static::firstOrCreate([], [
            'nama_sekolah' => 'RA Daarussalam',
            'nsm' => '101232010146',
            'npsn' => '69733124',
            'akreditasi' => 'B',
            'alamat' => 'Bojonggede, Kabupaten Bogor',
        ]);
    }
}