<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StorePendaftaranRequest;
use App\Models\GelombangPpdb;
use App\Models\OrangTuaSiswa;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Services\RegistrationNumberService;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicRegistrationController extends Controller
{
    /**
     * Display the registration form if eligible.
     */
    public function create(Request $request): View|RedirectResponse
    {
        // Check eligibility
        $eligibility = $this->checkEligibility();

        if (! $eligibility['eligible']) {
            return redirect('/')
                ->with('error', $eligibility['message']);
        }

        $tahunAjaran = $eligibility['tahun_ajaran'];
        $gelombang = $eligibility['gelombang'];
        $remainingSeats = $eligibility['remaining_seats'];

        // Determine which classes are available
        $classes = [];
        if ($remainingSeats['A'] > 0) {
            $classes['A'] = "Kelas A (Sisa: {$remainingSeats['A']})";
        }
        if ($remainingSeats['B'] > 0) {
            $classes['B'] = "Kelas B (Sisa: {$remainingSeats['B']})";
        }

        return view('public.daftar', [
            'tahun_ajaran' => $tahunAjaran,
            'gelombang' => $gelombang,
            'remaining_seats' => $remainingSeats,
            'available_classes' => $classes,
        ]);
    }

    /**
     * Store the registration (4-stage form submitted in single POST).
     */
    public function store(StorePendaftaranRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        // gelombang_id is merged by StorePendaftaranRequest::validateOpenWave(), not a rule key,
        // so it is absent from validated().
        $gelombangId = $request->input('gelombang_id');

        try {
            $registrationNumber = DB::transaction(function () use ($validated, $gelombangId) {
                $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

                // Generate registration number
                $registrationNumber = app(RegistrationNumberService::class)->generate($tahunAjaran->id);

                // Create pendaftaran_siswa
                $pendaftaran = PendaftaranSiswa::create([
                    'no_pendaftaran' => $registrationNumber,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'gelombang_id' => $gelombangId,
                    'jalur_daftar' => 'online',
                    'kelompok_belajar' => $validated['kelompok_belajar'],
                    'ukuran_seragam' => $validated['ukuran_seragam'],
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'nama_panggilan' => $validated['nama_panggilan'],
                    'nik_anak' => $validated['nik_anak'],
                    'no_akta_lahir' => $validated['no_akta_lahir'],
                    'tempat_lahir' => $validated['tempat_lahir'],
                    'tanggal_lahir' => $validated['tanggal_lahir'],
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                    'anak_ke' => $validated['anak_ke'],
                    'jumlah_saudara' => $validated['jumlah_saudara'],
                    'alamat_lengkap' => $validated['alamat_lengkap'],
                    'status_pendaftaran' => 'menunggu_verifikasi',
                    'status_berkas' => 'belum_dicek',
                    'is_active' => 1,
                ]);

                // Create orang_tua_siswa
                OrangTuaSiswa::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'no_kk' => $validated['no_kk'],
                    'nama_ayah' => $validated['nama_ayah'],
                    'nik_ayah' => $validated['nik_ayah'],
                    'pekerjaan_ayah' => $validated['pekerjaan_ayah'],
                    'penghasilan_ayah' => $validated['penghasilan_ayah'],
                    'nama_ibu' => $validated['nama_ibu'],
                    'nik_ibu' => $validated['nik_ibu'],
                    'pekerjaan_ibu' => $validated['pekerjaan_ibu'],
                    'penghasilan_ibu' => $validated['penghasilan_ibu'],
                    'no_hp_wa' => $validated['no_hp_wa'],
                ]);

                // Consent (FR-018) is validated as accepted but stored nowhere:
                // audit-log the fact a consent was given, without personal data (UU PDP).
                \Log::info("Persetujuan data diterima untuk pendaftaran {$pendaftaran->id}");

                return $registrationNumber;
            });

            return redirect('/')
                ->with('success', 'Pendaftaran berhasil! Nomor pendaftaran Anda: ' . $registrationNumber);
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Registration failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.');
        }
    }

    /**
     * Check registration eligibility.
     * Returns array with 'eligible' boolean and related data.
     */
    private function checkEligibility(): array
    {
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        if (! $tahunAjaran) {
            return [
                'eligible' => false,
                'message' => 'Tidak ada tahun ajaran aktif',
            ];
        }

        $today = now('Asia/Jakarta')->format('Y-m-d');
        $gelombang = GelombangPpdb::where('tahun_ajaran_id', $tahunAjaran->id)
            ->where('status_buka', true)
            ->where('tanggal_mulai', '<=', $today)
            ->where('tanggal_selesai', '>=', $today)
            ->first();

        if (! $gelombang) {
            return [
                'eligible' => false,
                'message' => 'Belum ada gelombang pendaftaran yang dibuka',
            ];
        }

        $quotaService = app(QuotaService::class);
        $remainingA = $quotaService->remainingSeats($tahunAjaran, 'A');
        $remainingB = $quotaService->remainingSeats($tahunAjaran, 'B');

        if ($remainingA <= 0 && $remainingB <= 0) {
            return [
                'eligible' => false,
                'message' => 'Kuota Kelas A dan Kelas B telah penuh',
            ];
        }

        return [
            'eligible' => true,
            'tahun_ajaran' => $tahunAjaran,
            'gelombang' => $gelombang,
            'remaining_seats' => ['A' => $remainingA, 'B' => $remainingB],
        ];
    }
}