<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectPendaftaranRequest;
use App\Http\Requests\Admin\StorePendaftaranAdminRequest;
use App\Http\Requests\Admin\UpdatePendaftaranRequest;
use App\Http\Requests\Admin\UpdateStatusBerkasRequest;
use App\Models\GelombangPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use App\Services\PembayaranService;
use App\Services\PendaftaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;

class PendaftaranController extends Controller
{
    public function __construct(private PendaftaranService $service) {}

    public function index(Request $request): View
    {
        Gate::authorize('view-registrations');

        $filters = $request->only(['q', 'status', 'status_berkas', 'kelas', 'jalur_daftar', 'gelombang_id', 'tahun_ajaran_id']);

        return view('admin.pendaftaran.index', [
            'pendaftaran' => PendaftaranSiswa::with(['orangTua', 'gelombang', 'tahunAjaran', 'pembayaran'])
                ->filtered($filters)
                ->latest('id')
                ->paginate(25)
                ->withQueryString(),
            'filters' => $filters,
            'daftarTahun' => TahunAjaran::orderByDesc('nama_tahun')->get(),
            'daftarGelombang' => GelombangPpdb::orderBy('nomor_gelombang')->get(),
        ]);
    }

    public function show(PendaftaranSiswa $pendaftaran): View
    {
        Gate::authorize('view-registrations');

        $pendaftaran->load(['orangTua', 'pembayaran.user', 'tahunAjaran', 'gelombang', 'verifiedBy', 'approvedBy']);
        $pembayaran = app(PembayaranService::class);

        return view('admin.pendaftaran.show', [
            'pendaftaran' => $pendaftaran,
            'totalDibayar' => $pembayaran->totalDibayar($pendaftaran),
            'sisaTagihan' => $pembayaran->sisaTagihan($pendaftaran),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('update-registrations');

        return view('admin.pendaftaran.create', [
            'daftarTahun' => TahunAjaran::orderByDesc('nama_tahun')->get(),
            'daftarGelombang' => GelombangPpdb::with('tahunAjaran')->orderBy('nomor_gelombang')->get(),
            'tahunAktif' => TahunAjaran::where('is_active', true)->first(),
        ]);
    }

    public function store(StorePendaftaranAdminRequest $request): RedirectResponse
    {
        Gate::authorize('update-registrations');

        $pendaftaran = $this->service->createOffline($request->validated());

        return redirect()
            ->route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran)
            ->with('success', "Pendaftaran luring {$pendaftaran->no_pendaftaran} tersimpan.");
    }

    public function edit(PendaftaranSiswa $pendaftaran): View
    {
        Gate::authorize('update-registrations');

        $pendaftaran->load(['orangTua', 'tahunAjaran', 'gelombang']);

        return view('admin.pendaftaran.edit', ['pendaftaran' => $pendaftaran]);
    }

    public function update(UpdatePendaftaranRequest $request, PendaftaranSiswa $pendaftaran): RedirectResponse
    {
        Gate::authorize('update-registrations');

        try {
            $this->service->update($pendaftaran, $request->validated());
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['kelompok_belajar' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran)
            ->with('success', 'Data pendaftar diperbarui.');
    }

    public function updateBerkas(UpdateStatusBerkasRequest $request, PendaftaranSiswa $pendaftaran): RedirectResponse
    {
        Gate::authorize('verify-registrations');

        $this->service->updateBerkas(
            $pendaftaran,
            $request->validated()['status_berkas'],
            $request->validated()['catatan_kekurangan'] ?? null
        );

        return redirect()
            ->route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran)
            ->with('success', 'Status berkas diperbarui.');
    }

    public function reject(RejectPendaftaranRequest $request, PendaftaranSiswa $pendaftaran): RedirectResponse
    {
        Gate::authorize('update-registrations');

        try {
            $this->service->reject($pendaftaran, $request->validated()['alasan_penolakan']);
        } catch (RuntimeException $e) {
            return back()->withErrors(['alasan_penolakan' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.pendaftaran.show', $pendaftaran->no_pendaftaran)
            ->with('success', 'Pendaftar ditolak dan kursi dilepas bila sempat terpakai.');
    }

    public function destroy(PendaftaranSiswa $pendaftaran): RedirectResponse
    {
        Gate::authorize('delete-registrations');

        $this->service->softDelete($pendaftaran);

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', 'Pendaftar dihapus dan kursi dilepas bila sempat terpakai.');
    }
}
