<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePembayaranRequest;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Services\PembayaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;

class PembayaranController extends Controller
{
    public function __construct(private PembayaranService $service) {}

    public function store(StorePembayaranRequest $request, PendaftaranSiswa $pendaftaran): RedirectResponse
    {
        Gate::authorize('manage-payments');

        $this->service->record($pendaftaran, $request->validated(), auth()->id());

        return redirect()
            ->route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran)
            ->with('success', 'Pembayaran tercatat.');
    }

    public function verify(PendaftaranSiswa $pendaftaran): RedirectResponse
    {
        Gate::authorize('verify-registrations');

        try {
            $this->service->verify($pendaftaran, auth()->id());
        } catch (RuntimeException $e) {
            return back()->withErrors(['verifikasi' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran)
            ->with('success', 'Pembayaran pertama terverifikasi dan kursi terpakai.');
    }

    public function rekap(): View
    {
        Gate::authorize('view-registrations');

        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        return view('admin.pembayaran.rekap', [
            'tahunAjaran' => $tahunAjaran,
            'pembayaran' => $tahunAjaran ? $this->service->rekap($tahunAjaran) : collect(),
        ]);
    }
}
