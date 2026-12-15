<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuruRequest;
use App\Models\Guru;
use App\Services\CmsImageService;
use Illuminate\Support\Facades\Gate;

class GuruController extends Controller
{
    public function __construct(private CmsImageService $images) {}

    public function index()
    {
        Gate::authorize('manage-staff');

        return view('admin.guru.index', ['items' => Guru::orderBy('urutan')->orderBy('nama_lengkap')->get()]);
    }

    public function create()
    {
        Gate::authorize('manage-staff');

        return view('admin.guru.create', ['item' => new Guru]);
    }

    public function store(GuruRequest $request)
    {
        Gate::authorize('manage-staff');

        $this->images->save(new Guru, $request->validated());

        return redirect()->route('admin.guru.index');
    }

    public function edit(Guru $guru)
    {
        Gate::authorize('manage-staff');

        return view('admin.guru.edit', ['item' => $guru]);
    }

    public function update(GuruRequest $request, Guru $guru)
    {
        Gate::authorize('manage-staff');

        $this->images->save($guru, $request->validated());

        return redirect()->route('admin.guru.index');
    }

    public function destroy(Guru $guru)
    {
        Gate::authorize('manage-staff');
        $this->images->delete($guru);

        return redirect()->route('admin.guru.index');
    }
}
