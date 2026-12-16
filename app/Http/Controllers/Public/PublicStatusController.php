<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranSiswa;
use App\Services\MaskingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicStatusController extends Controller
{
    /**
     * Check registration status with NIK + last 4 digits of phone.
     */
    public function check(Request $request): JsonResponse|RedirectResponse|View
    {
        $request->validate([
            'nik_anak' => ['required', 'digits:16'],
            'no_hp_wa_last4' => ['required', 'string', 'min:4', 'max:4'],
        ]);

        $nikAnak = $request->input('nik_anak');
        $last4 = $request->input('no_hp_wa_last4');

        // Find registration with matching NIK and phone last 4 digits
        // Use the normalized phone (stored format: 08xxxxxxxxxx)
        $pendaftaran = PendaftaranSiswa::where('nik_anak', $nikAnak)
            ->whereHas('orangTua', function ($query) use ($last4) {
                $query->whereRaw('RIGHT(no_hp_wa, 4) = ?', [$last4]);
            })
            ->with('orangTua', 'tahunAjaran', 'gelombang')
            ->first();

        if (! $pendaftaran) {
            // Uniform error to prevent NIK enumeration
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan',
                ], 404);
            }

            return back()
                ->with('error', 'Data tidak ditemukan');
        }

        // Get payment info if exists
        $pembayaran = $pendaftaran->pembayaran()->latest()->first();
        $paymentStatus = $pembayaran ? $pembayaran->status : 'belum_bayar';
        $paymentAmount = $pembayaran ? $pembayaran->nominal : 0;

        // Apply masking
        $masking = app(MaskingService::class);

        $data = [
            'success' => true,
            'data' => [
                'no_pendaftaran' => $pendaftaran->no_pendaftaran,
                'nama_lengkap' => $pendaftaran->nama_lengkap,
                'nik_anak' => $masking->maskNik($pendaftaran->nik_anak),
                'kelompok_belajar' => $pendaftaran->kelompok_belajar,
                'tahun_ajaran' => $pendaftaran->tahunAjaran?->nama_tahun,
                'gelombang' => $pendaftaran->gelombang?->nama_gelombang,
                'status_pendaftaran' => $pendaftaran->status_pendaftaran,
                'status_berkas' => $pendaftaran->status_berkas,
                'orang_tua' => [
                    'nama_ayah' => $pendaftaran->orangTua?->nama_ayah,
                    'nama_ibu' => $pendaftaran->orangTua?->nama_ibu,
                    'no_hp_wa' => $pendaftaran->orangTua ? $masking->maskPhone($pendaftaran->orangTua->no_hp_wa) : null,
                    'alamat' => $masking->maskAddress($pendaftaran->alamat_lengkap),
                ],
                'pembayaran' => [
                    'status' => $paymentStatus,
                    'nominal' => $paymentAmount,
                ],
            ],
        ];

        if ($request->expectsJson()) {
            return response()->json($data);
        }

        return view('public.cek-status', ['data' => $data]);
    }

    /**
     * Display detailed status view by registration number (token).
     */
    public function token(Request $request, string $no): View|RedirectResponse
    {
        $pendaftaran = PendaftaranSiswa::where('no_pendaftaran', $no)
            ->with('orangTua', 'tahunAjaran', 'gelombang')
            ->first();

        if (! $pendaftaran) {
            return redirect('/')
                ->with('error', 'Data tidak ditemukan');
        }

        // Get payment info if exists
        $pembayaran = $pendaftaran->pembayaran()->latest()->first();
        $paymentStatus = $pembayaran ? $pembayaran->status : 'belum_bayar';
        $paymentAmount = $pembayaran ? $pembayaran->nominal : 0;

        // Apply masking
        $masking = app(MaskingService::class);

        $data = [
            'no_pendaftaran' => $pendaftaran->no_pendaftaran,
            'nama_lengkap' => $pendaftaran->nama_lengkap,
            'nama_panggilan' => $pendaftaran->nama_panggilan,
            'nik_anak' => $masking->maskNik($pendaftaran->nik_anak),
            'no_akta_lahir' => $pendaftaran->no_akta_lahir,
            'tempat_lahir' => $pendaftaran->tempat_lahir,
            'tanggal_lahir' => $pendaftaran->tanggal_lahir?->format('d/m/Y'),
            'jenis_kelamin' => $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
            'anak_ke' => $pendaftaran->anak_ke,
            'jumlah_saudara' => $pendaftaran->jumlah_saudara,
            'alamat_lengkap' => $masking->maskAddress($pendaftaran->alamat_lengkap),
            'ukuran_seragam' => $pendaftaran->ukuran_seragam,
            'kelompok_belajar' => $pendaftaran->kelompok_belajar,
            'tahun_ajaran' => $pendaftaran->tahunAjaran?->nama_tahun,
            'gelombang' => $pendaftaran->gelombang?->nama_gelombang,
            'status_pendaftaran' => $pendaftaran->status_pendaftaran,
            'status_berkas' => $pendaftaran->status_berkas,
            'jalur_daftar' => $pendaftaran->jalur_daftar,
            'orang_tua' => [
                'no_kk' => $masking->maskNik($pendaftaran->orangTua?->no_kk ?? ''),
                'nama_ayah' => $pendaftaran->orangTua?->nama_ayah,
                'nik_ayah' => $pendaftaran->orangTua ? $masking->maskNik($pendaftaran->orangTua->nik_ayah) : null,
                'pekerjaan_ayah' => $pendaftaran->orangTua?->pekerjaan_ayah,
                'penghasilan_ayah' => $pendaftaran->orangTua?->penghasilan_ayah,
                'nama_ibu' => $pendaftaran->orangTua?->nama_ibu,
                'nik_ibu' => $pendaftaran->orangTua ? $masking->maskNik($pendaftaran->orangTua->nik_ibu) : null,
                'pekerjaan_ibu' => $pendaftaran->orangTua?->pekerjaan_ibu,
                'penghasilan_ibu' => $pendaftaran->orangTua?->penghasilan_ibu,
                'no_hp_wa' => $pendaftaran->orangTua ? $masking->maskPhone($pendaftaran->orangTua->no_hp_wa) : null,
                'alamat_ortu' => $masking->maskAddress($pendaftaran->alamat_lengkap),
            ],
            'pembayaran' => [
                'status' => $paymentStatus,
                'nominal' => $paymentAmount,
                'tanggal_bayar' => $pembayaran?->tanggal_bayar?->format('d/m/Y'),
                'bukti_bayar' => $pembayaran?->bukti_bayar,
            ],
        ];

        return view('public.token', $data);
    }
}