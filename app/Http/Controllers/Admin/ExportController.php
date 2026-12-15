<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Services\PdfExportService;
use App\Services\ExcelExportService;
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
        Gate::authorize('manage-academic-years');

        // Verify the pendaftaran belongs to this tahun_ajaran
        if ($pendaftaran->tahun_ajaran_id !== $tahunAjaran->id) {
            abort(404);
        }

        return $this->pdfExport->downloadRegistrationForm($pendaftaran);
    }

    public function registrationListPdf(TahunAjaran $tahunAjaran, Request $request)
    {
        Gate::authorize('manage-academic-years');

        $kelas = $request->get('kelas');
        $status = $request->get('status');

        return $this->pdfExport->downloadRegistrationList($tahunAjaran, $kelas, $status);
    }

    public function registrationListExcel(TahunAjaran $tahunAjaran, Request $request)
    {
        Gate::authorize('manage-academic-years');

        $kelas = $request->get('kelas');
        $status = $request->get('status');

        return $this->excelExport->downloadRegistrationList($tahunAjaran, $kelas, $status);
    }
}