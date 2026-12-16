<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApprovePendaftaranRequest;
use App\Models\PendaftaranSiswa;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

class PendaftaranApprovalController extends Controller
{
    public function __construct(private PendaftaranService $service) {}

    public function approve(ApprovePendaftaranRequest $request, PendaftaranSiswa $pendaftaran): RedirectResponse
    {
        Gate::authorize('approve-registrations');

        try {
            $this->service->approve($pendaftaran, $request->validated()['kelompok_belajar'], auth()->id());
        } catch (RuntimeException $e) {
            return back()->withErrors(['kelompok_belajar' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran)
            ->with('success', 'Pendaftar disetujui sebagai diterima.');
    }
}
