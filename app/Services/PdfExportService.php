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

    public function generateRegistrationList(TahunAjaran $tahunAjaran, ?string $kelas = null, ?string $status = null): string
    {
        $query = PendaftaranSiswa::where('tahun_ajaran_id', $tahunAjaran->id)
            ->with(['orangTua', 'gelombang'])
            ->orderBy('kelompok_belajar')
            ->orderBy('nama_lengkap');

        if ($kelas) {
            $query->where('kelompok_belajar', $kelas);
        }

        if ($status) {
            $query->where('status_pendaftaran', $status);
        }

        $pendaftarans = $query->get();

        $pdf = Pdf::loadView('exports.registration-list', [
            'pendaftarans' => $pendaftarans,
            'tahunAjaran' => $tahunAjaran,
            'kelas' => $kelas,
            'status' => $status,
        ])->setPaper('a4', 'landscape');

        return $pdf->output();
    }

    public function downloadRegistrationList(TahunAjaran $tahunAjaran, ?string $kelas = null, ?string $status = null)
    {
        $pdf = $this->generateRegistrationList($tahunAjaran, $kelas, $status);
        $filename = "daftar-pendaftar-{$tahunAjaran->nama_tahun}";
        if ($kelas) {
            $filename .= "-kelas-{$kelas}";
        }
        if ($status) {
            $filename .= "-{$status}";
        }
        $filename .= ".pdf";

        return response($pdf)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}