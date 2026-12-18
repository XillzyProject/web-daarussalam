<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BeritaAgenda;
use App\Models\Fasilitas;
use App\Models\GelombangPpdb;
use App\Models\Guru;
use App\Models\KurikulumMateri;
use App\Models\PrestasiSiswa;
use App\Models\ProfilSekolah;
use App\Models\TahunAjaran;
use App\Services\QuotaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicHomeController extends Controller
{
    /**
     * Display the public home page with school information and registration status.
     */
    public function index(Request $request): View
    {
        // Get active academic year
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        // Get current open wave
        $gelombang = null;
        if ($tahunAjaran) {
            $today = now('Asia/Jakarta')->format('Y-m-d');
            $gelombang = GelombangPpdb::where('tahun_ajaran_id', $tahunAjaran->id)
                ->where('status_buka', true)
                ->where('tanggal_mulai', '<=', $today)
                ->where('tanggal_selesai', '>=', $today)
                ->first();
        }

        // Get remaining seats for both classes
        $remainingSeats = ['A' => 0, 'B' => 0];
        if ($tahunAjaran) {
            $quotaService = app(QuotaService::class);
            $remainingSeats['A'] = $quotaService->remainingSeats($tahunAjaran, 'A');
            $remainingSeats['B'] = $quotaService->remainingSeats($tahunAjaran, 'B');
        }

        $data = [
            'profil_sekolah' => ProfilSekolah::first(),
            'kurikulum_materi' => KurikulumMateri::where('is_active', true)->get(),
            'fasilitas' => Fasilitas::all(),
            'guru' => Guru::orderBy('urutan')->get(),
            'berita_agenda' => BeritaAgenda::where('is_published', true)
                ->where('jenis', 'berita')
                ->latest()
                ->take(5)
                ->get(),
            'prestasi_siswa' => PrestasiSiswa::latest()->take(10)->get(),
            'tahun_ajaran' => $tahunAjaran,
            'gelombang' => $gelombang,
            'remaining_seats' => $remainingSeats,
        ];

        return view('public.home', $data);
    }
}