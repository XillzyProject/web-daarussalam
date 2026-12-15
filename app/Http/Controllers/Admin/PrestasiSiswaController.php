<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PrestasiSiswaRequest;
use App\Models\PrestasiSiswa;
use App\Services\CmsImageService;
use Illuminate\Support\Facades\Gate;

class PrestasiSiswaController extends Controller
{
    public function __construct(private CmsImageService $images) {}

    public function index()
    {
        Gate::authorize('manage-achievements-admin');

        return view('admin.prestasi-siswa.index', ['items' => PrestasiSiswa::orderByDesc('tahun')->get()]);
    }

    public function create()
    {
        Gate::authorize('manage-achievements-admin');

        return view('admin.prestasi-siswa.create', ['item' => new PrestasiSiswa]);
    }

    public function store(PrestasiSiswaRequest $request)
    {
        Gate::authorize('manage-achievements-admin');

        $this->images->save(new PrestasiSiswa, $request->validated());

        return redirect()->route('admin.prestasi-siswa.index');
    }

    public function edit(PrestasiSiswa $prestasi_siswa)
    {
        Gate::authorize('manage-achievements-admin');

        return view('admin.prestasi-siswa.edit', ['item' => $prestasi_siswa]);
    }

    public function update(PrestasiSiswaRequest $request, PrestasiSiswa $prestasi_siswa)
    {
        Gate::authorize('manage-achievements-admin');

        $this->images->save($prestasi_siswa, $request->validated());

        return redirect()->route('admin.prestasi-siswa.index');
    }

    public function destroy(PrestasiSiswa $prestasi_siswa)
    {
        Gate::authorize('manage-achievements-admin');
        $this->images->delete($prestasi_siswa);

        return redirect()->route('admin.prestasi-siswa.index');
    }
}
