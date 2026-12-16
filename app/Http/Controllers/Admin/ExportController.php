<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Services\ExcelExportService;
use App\Services\PdfExportService;
use App\Services\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExportController extends Controller
{
    public function __construct(
        private PdfExportService $pdfExport,
        private ExcelExportService $excelExport
    ) {}

    public function registrationForm(TahunAjaran $tahunAjaran, PendaftaranSiswa $pendaftaran)
    {
        Gate::authorize('view-registrations');

        // Verify the pendaftaran belongs to this tahun_ajaran
        if ($pendaftaran->tahun_ajaran_id !== $tahunAjaran->id) {
            abort(404);
        }

        return $this->pdfExport->downloadRegistrationForm($pendaftaran);
    }

    public function registrationListPdf(TahunAjaran $tahunAjaran, Request $request)
    {
        Gate::authorize('view-registrations');

        return $this->pdfExport->downloadRegistrationList($tahunAjaran, $this->filters($request, $tahunAjaran));
    }

    public function registrationListExcel(TahunAjaran $tahunAjaran, Request $request)
    {
        Gate::authorize('view-registrations');

        return $this->excelExport->downloadRegistrationList($tahunAjaran, $this->filters($request, $tahunAjaran));
    }

    public function paymentRecapPdf()
    {
        Gate::authorize('view-registrations');

        $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

        return $this->pdfExport->downloadPaymentRecap($tahunAjaran, app(PembayaranService::class)->rekap($tahunAjaran));
    }

    public function paymentRecapExcel()
    {
        Gate::authorize('view-registrations');

        $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

        return $this->excelExport->downloadPaymentRecap($tahunAjaran, app(PembayaranService::class)->rekap($tahunAjaran));
    }

    /**
     * @return array<string, mixed>
     */
    private function filters(Request $request, TahunAjaran $tahunAjaran): array
    {
        return [
            'q' => $request->get('q'),
            'kelas' => $request->get('kelas'),
            'status' => $request->get('status'),
            'status_berkas' => $request->get('status_berkas'),
            'gelombang_id' => $request->get('gelombang_id'),
            'jalur_daftar' => $request->get('jalur_daftar'),
            'tahun_ajaran_id' => $tahunAjaran->id,
        ];
    }
}
