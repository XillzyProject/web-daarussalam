<?php

namespace App\Services;

use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfExportService
{
    public function generateRegistrationForm(PendaftaranSiswa $pendaftaran): string
    {
        $pendaftaran->load(['orangTua', 'tahunAjaran', 'gelombang']);
        $tahunAjaran = $pendaftaran->tahunAjaran;

        $pdf = Pdf::loadView('exports.registration-form', [
            'pendaftaran' => $pendaftaran,
            'tahunAjaran' => $tahunAjaran,
        ])->setPaper('a4', 'portrait');

        return $pdf->output();
    }

    public function downloadRegistrationForm(PendaftaranSiswa $pendaftaran)
    {
        $pdf = $this->generateRegistrationForm($pendaftaran);
        $filename = "formulir-pendaftaran-{$pendaftaran->no_pendaftaran}.pdf";

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    /**
     * @param  array<string, mixed>  $filters  q, kelas, status, status_berkas, gelombang_id, jalur_daftar
     */
    public function generateRegistrationList(TahunAjaran $tahunAjaran, array $filters = []): string
    {
        $pendaftarans = PendaftaranSiswa::where('tahun_ajaran_id', $tahunAjaran->id)
            ->filtered($filters)
            ->with(['orangTua', 'gelombang'])
            ->orderBy('kelompok_belajar')
            ->orderBy('nama_lengkap')
            ->get();

        $pdf = Pdf::loadView('exports.registration-list', [
            'pendaftarans' => $pendaftarans,
            'tahunAjaran' => $tahunAjaran,
            'kelas' => $filters['kelas'] ?? null,
            'status' => $filters['status'] ?? null,
        ])->setPaper('a4', 'landscape');

        return $pdf->output();
    }

    public function downloadRegistrationList(TahunAjaran $tahunAjaran, array $filters = [])
    {
        $pdf = $this->generateRegistrationList($tahunAjaran, $filters);
        $filename = "daftar-pendaftar-{$tahunAjaran->nama_tahun}";
        if (! empty($filters['kelas'])) {
            $filename .= "-kelas-{$filters['kelas']}";
        }
        if (! empty($filters['status'])) {
            $filename .= "-{$filters['status']}";
        }
        $filename .= ".pdf";

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function generatePaymentRecap(TahunAjaran $tahunAjaran, $pembayaran): string
    {
        $pdf = Pdf::loadView('admin.exports.pembayaran-rekap', [
            'pembayaran' => $pembayaran,
            'tahunAjaran' => $tahunAjaran,
        ])->setPaper('a4', 'landscape');

        return $pdf->output();
    }

    public function downloadPaymentRecap(TahunAjaran $tahunAjaran, $pembayaran)
    {
        $pdf = $this->generatePaymentRecap($tahunAjaran, $pembayaran);

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename=\"rekap-pembayaran-{$tahunAjaran->nama_tahun}.pdf\"");
    }
}