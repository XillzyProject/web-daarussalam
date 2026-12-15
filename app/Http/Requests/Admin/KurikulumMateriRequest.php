<?php

namespace App\Http\Requests\Admin;

class KurikulumMateriRequest extends CmsRequest
{
    public function rules(): array
    {
        return [
            'kategori' => 'required|in:kurikulum,program_harian,ekstrakurikuler',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:65535',
            'jadwal_atau_usia' => 'nullable|string|max:255',
            'urutan' => 'sometimes|integer|between:0,2147483647',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
