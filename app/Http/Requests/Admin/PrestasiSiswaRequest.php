<?php

namespace App\Http\Requests\Admin;

class PrestasiSiswaRequest extends CmsRequest
{
    public function rules(): array
    {
        return [
            'nama_kegiatan' => 'required|string|max:255',
            'tingkat' => 'required|string|max:50',
            'peringkat' => 'required|string|max:50',
            'tahun' => 'required|integer|between:1901,2155',
            'nama_peraih' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:65535',
            'foto' => $this->imageRules(),
        ];
    }
}
