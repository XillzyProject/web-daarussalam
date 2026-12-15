<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KurikulumMateriRequest;
use App\Models\KurikulumMateri;
use Illuminate\Support\Facades\Gate;

class KurikulumMateriController extends Controller
{
    public function index()
    {
        Gate::authorize('manage-curriculum-admin');

        return view('admin.kurikulum-materi.index', ['items' => KurikulumMateri::orderBy('urutan')->get()]);
    }

    public function create()
    {
        Gate::authorize('manage-curriculum-admin');

        return view('admin.kurikulum-materi.create', ['item' => new KurikulumMateri]);
    }

    public function store(KurikulumMateriRequest $request)
    {
        Gate::authorize('manage-curriculum-admin');

        KurikulumMateri::create($request->validated());

        return redirect()->route('admin.kurikulum-materi.index');
    }

    public function edit(KurikulumMateri $kurikulum_materi)
    {
        Gate::authorize('manage-curriculum-admin');

        return view('admin.kurikulum-materi.edit', ['item' => $kurikulum_materi]);
    }

    public function update(KurikulumMateriRequest $request, KurikulumMateri $kurikulum_materi)
    {
        Gate::authorize('manage-curriculum-admin');

        $kurikulum_materi->update($request->validated());

        return redirect()->route('admin.kurikulum-materi.index');
    }

    public function destroy(KurikulumMateri $kurikulum_materi)
    {
        Gate::authorize('manage-curriculum-admin');
        $kurikulum_materi->delete();

        return redirect()->route('admin.kurikulum-materi.index');
    }
}
