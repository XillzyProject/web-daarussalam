<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfilSekolahRequest;
use App\Models\ProfilSekolah;
use App\Services\ProfilSekolahService;
use Illuminate\Support\Facades\Gate;

class ProfilSekolahController extends Controller
{
    public function __construct(private ProfilSekolahService $profilSekolah) {}

    public function edit()
    {
        Gate::authorize('edit-school-profile');

        return view('admin.profil-sekolah.edit', ['profil' => $this->profilSekolah->getProfile()]);
    }

    public function update(ProfilSekolahRequest $request)
    {
        Gate::authorize('edit-school-profile');

        $this->profilSekolah->updateProfile($request->validated());

        return redirect()->route('admin.profil-sekolah.edit')->with('success', 'Profil berhasil disimpan.');
    }

    public function store(): never
    {
        abort(403);
    }

    public function destroy(): never
    {
        abort(403);
    }
}
