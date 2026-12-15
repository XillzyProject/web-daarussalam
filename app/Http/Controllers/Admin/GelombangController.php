<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GelombangRequest;
use App\Models\GelombangPpdb;
use App\Services\GelombangService;

class GelombangController extends Controller
{
    public function index()
    {
        $items = GelombangPpdb::with('tahunAjaran')->orderByDesc('tahun_ajaran_id')->orderBy('nomor_gelombang')->get();

        return view('admin.gelombang.index', compact('items'));
    }

    public function edit(GelombangPpdb $gelombang)
    {
        return view('admin.gelombang.edit', ['item' => $gelombang]);
    }

    public function update(GelombangRequest $request, GelombangPpdb $gelombang, GelombangService $waves)
    {
        $waves->update($gelombang, $request->validated());

        return redirect()->route('admin.gelombang.index');
    }

    public function store(): never
    {
        abort(405);
    }

    public function destroy(): never
    {
        abort(405);
    }
}
