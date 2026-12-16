<?php

namespace App\Http\Requests\Admin;

class UpdatePendaftaranRequest extends StorePendaftaranAdminRequest
{
    public function rules(): array
    {
        /** @var \App\Models\PendaftaranSiswa $pendaftaran */
        $pendaftaran = $this->route('pendaftaran');

        $this->merge([
            'tahun_ajaran_id' => $pendaftaran->tahun_ajaran_id,
            'gelombang_id' => $pendaftaran->gelombang_id,
        ]);

        $rules = parent::rules();
        unset($rules['tahun_ajaran_id'], $rules['gelombang_id']);

        $rules['nik_anak'] = ['required', 'digits:16', $this->uniqueNik($pendaftaran->tahunAjaran, $pendaftaran->id)];

        return $rules;
    }
}
