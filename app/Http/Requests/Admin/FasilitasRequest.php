<?php

namespace App\Http\Requests\Admin;

class FasilitasRequest extends CmsRequest
{
    public function rules(): array
    {
        return [
            'nama_fasilitas' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:65535',
            'kondisi' => 'sometimes|required|string|max:50',
            'foto' => $this->imageRules(),
        ];
    }
}
