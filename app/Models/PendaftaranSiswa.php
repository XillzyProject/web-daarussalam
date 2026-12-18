<?php

namespace App\Models;

use App\Observers\PendaftaranSiswaObserver;
use App\Services\QuotaService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PendaftaranSiswa extends Model
{
    use HasFactory, SoftDeletes;

    public const SEAT_STATUSES = ['terverifikasi', 'diterima'];

    protected $table = 'pendaftaran_siswa';
    protected $fillable = [
        'no_pendaftaran',
        'tahun_ajaran_id',
        'gelombang_id',
        'jalur_daftar',
        'kelompok_belajar',
        'ukuran_seragam',
        'nama_lengkap',
        'nama_panggilan',
        'nik_anak',
        'no_akta_lahir',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'anak_ke',
        'jumlah_saudara',
        'alamat_lengkap',
        'status_berkas',
        'catatan_kekurangan',
        'alasan_penolakan',
        'status_pendaftaran',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
        'is_active',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'anak_ke' => 'integer',
        'jumlah_saudara' => 'integer',
        'is_active' => 'boolean',
        'verified_by' => 'integer',
        'verified_at' => 'datetime',
        'approved_by' => 'integer',
        'approved_at' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    protected static function booted(): void
    {
        // Register observer for is_active NULL on soft delete
        static::observe(PendaftaranSiswaObserver::class);

        // restore() also fires saved, before Eloquent replaces the original attributes.
        static::saved(function (self $student) {
            $before = self::seat($student->getRawOriginal());
            $after = self::seat($student->getAttributes());
            if ($before !== $after) {
                self::syncSeats([$before, $after]);
            }
        });

        static::deleted(function (self $student) {
            // SoftDeletes has already synchronized deleted_at on the original model.
            $attributes = $student->getRawOriginal();
            if (! $student->isForceDeleting()) {
                unset($attributes['deleted_at']);
            }
            self::syncSeats([self::seat($attributes)]);
        });
    }

    private static function seat(array $attributes): ?array
    {
        if (isset($attributes['deleted_at']) || ! in_array($attributes['status_pendaftaran'] ?? null, self::SEAT_STATUSES, true)) {
            return null;
        }

        return [(int) $attributes['tahun_ajaran_id'], $attributes['kelompok_belajar']];
    }

    private static function syncSeats(array $seats): void
    {
        $classesByYear = [];
        foreach (array_filter($seats) as [$yearId, $class]) {
            $classesByYear[$yearId][] = $class;
        }
        if ($classesByYear) {
            app(QuotaService::class)->syncSeats($classesByYear);
        }
    }

    /**
     * Badge kolom Bayar untuk tabel admin (DESIGN.md §Table Pendaftar).
     * Nilai dihitung dari relasi pembayaran + tahunAjaran->total_biaya (bukan kolom fisik DB).
     * Relasi pembayaran di-eager-load oleh PendaftaranController@index (with('pembayaran')).
     */
    protected function statusBayar(): Attribute
    {
        return Attribute::make(get: function (): string {
            $dibayar = (int) $this->pembayaran->sum('nominal');
            $total = (int) (optional($this->tahunAjaran)->total_biaya ?? 0);

            if ($dibayar <= 0) {
                return 'belum_bayar';
            }

            return ($total > 0 && $dibayar >= $total) ? 'lunas' : 'cicilan';
        });
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function gelombang()
    {
        return $this->belongsTo(GelombangPpdb::class, 'gelombang_id');
    }

    public function orangTua()
    {
        return $this->hasOne(OrangTuaSiswa::class, 'pendaftaran_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(PembayaranPpdb::class, 'pendaftaran_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * Shared list filter used by the admin screen and both exports.
     * Soft-deleted rows are excluded by the SoftDeletes global scope.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFiltered($query, array $filters)
    {
        return $query
            ->when($filters['q'] ?? null, function ($q, $term) {
                $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';

                $q->where(fn ($w) => $w->where('nama_lengkap', 'like', $like)
                    ->orWhere('no_pendaftaran', 'like', $like)
                    ->orWhere('nik_anak', 'like', $like));
            })
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status_pendaftaran', $v))
            ->when($filters['status_berkas'] ?? null, fn ($q, $v) => $q->where('status_berkas', $v))
            ->when($filters['kelas'] ?? null, fn ($q, $v) => $q->where('kelompok_belajar', $v))
            ->when($filters['jalur_daftar'] ?? null, fn ($q, $v) => $q->where('jalur_daftar', $v))
            ->when($filters['gelombang_id'] ?? null, fn ($q, $v) => $q->where('gelombang_id', $v))
            ->when($filters['tahun_ajaran_id'] ?? null, fn ($q, $v) => $q->where('tahun_ajaran_id', $v));
    }

    public function getRouteKeyName(): string
    {
        return 'no_pendaftaran';
    }
}
