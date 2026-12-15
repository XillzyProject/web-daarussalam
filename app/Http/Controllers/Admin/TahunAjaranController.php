<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TahunAjaranRequest;
use App\Models\TahunAjaran;
use App\Services\TahunAjaranService;

class TahunAjaranController extends Controller
{
    public function __construct(private TahunAjaranService $years) {}

    public function index()
    {
        return view('admin.tahun-ajaran.index', ['items' => TahunAjaran::orderByDesc('nama_tahun')->get()]);
    }

    public function create()
    {
        return view('admin.tahun-ajaran.create');
    }

    public function store(TahunAjaranRequest $request)
    {
        $this->years->save($request->validated());

        return redirect()->route('admin.tahun-ajaran.index');
    }

    public function edit(TahunAjaran $tahun_ajaran)
    {
        return view('admin.tahun-ajaran.edit', ['item' => $tahun_ajaran]);
    }

    public function update(TahunAjaranRequest $request, TahunAjaran $tahun_ajaran)
    {
        $this->years->save($request->validated(), $tahun_ajaran);

        return redirect()->route('admin.tahun-ajaran.index');
    }

    public function destroy(TahunAjaran $tahun_ajaran)
    {
        $this->years->delete($tahun_ajaran);

        return redirect()->route('admin.tahun-ajaran.index');
    }
}
