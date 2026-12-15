<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FasilitasRequest;
use App\Models\Fasilitas;
use App\Services\CmsImageService;
use Illuminate\Support\Facades\Gate;

class FasilitasController extends Controller
{
    public function __construct(private CmsImageService $images) {}

    public function index()
    {
        Gate::authorize('manage-facilities-admin');

        return view('admin.fasilitas.index', ['items' => Fasilitas::orderBy('nama_fasilitas')->get()]);
    }

    public function create()
    {
        Gate::authorize('manage-facilities-admin');

        return view('admin.fasilitas.create', ['item' => new Fasilitas]);
    }

    public function store(FasilitasRequest $request)
    {
        Gate::authorize('manage-facilities-admin');

        $this->images->save(new Fasilitas, $request->validated());

        return redirect()->route('admin.fasilitas.index');
    }

    public function edit(Fasilitas $fasilita)
    {
        Gate::authorize('manage-facilities-admin');

        return view('admin.fasilitas.edit', ['item' => $fasilita]);
    }

    public function update(FasilitasRequest $request, Fasilitas $fasilita)
    {
        Gate::authorize('manage-facilities-admin');

        $this->images->save($fasilita, $request->validated());

        return redirect()->route('admin.fasilitas.index');
    }

    public function destroy(Fasilitas $fasilita)
    {
        Gate::authorize('manage-facilities-admin');
        $this->images->delete($fasilita);

        return redirect()->route('admin.fasilitas.index');
    }
}
