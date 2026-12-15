<?php

namespace App\Services;

use App\Models\ProfilSekolah;
use Illuminate\Support\Facades\DB;

class ProfilSekolahService
{
    public function getProfile(bool $lock = false): ProfilSekolah
    {
        $rows = ProfilSekolah::query()->when($lock, fn ($query) => $query->lockForUpdate())->limit(2)->get();
        abort_if($rows->isEmpty(), 404);
        abort_if($rows->count() > 1, 409, 'Terdapat lebih dari satu profil sekolah.');

        return $rows->first();
    }

    public function updateProfile(array $data): ProfilSekolah
    {
        return DB::transaction(function () use ($data) {
            $profile = $this->getProfile(true);
            $profile->update($data);

            return $profile->fresh();
        });
    }
}