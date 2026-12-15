<?php

namespace App\Http\Requests\Admin;

class GuruRequest extends CmsRequest
{
    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'jabatan' => 'required|string|max:100',
            'pendidikan_terakhir' => 'nullable|string|max:100',
            'tugas_kelas' => 'nullable|string|max:50',
            'urutan' => 'sometimes|integer|between:0,2147483647',
            'foto' => $this->imageRules(),
        ];
    }
}
