<?php

namespace App\Http\Requests\Admin;

class ProfilSekolahRequest extends CmsRequest
{
    public function rules(): array
    {
        return [
            'nama_sekolah' => 'required|string|max:255',
            'nsm' => 'required|string|max:50',
            'npsn' => 'required|string|max:50',
            'akreditasi' => 'required|string|max:10',
            'alamat' => 'required|string|max:65535',
            'visi' => 'nullable|string|max:65535',
            'misi' => 'nullable|string|max:65535',
            'sejarah' => 'nullable|string|max:65535',
            'no_telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'jam_operasional' => 'nullable|string|max:100',
        ];
    }
}
