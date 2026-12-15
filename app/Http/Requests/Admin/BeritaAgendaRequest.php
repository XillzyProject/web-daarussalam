<?php

namespace App\Http\Requests\Admin;

class BeritaAgendaRequest extends CmsRequest
{
    public function rules(): array
    {
        return [
            'jenis' => 'required|in:berita,agenda',
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string|max:65535',
            'isi_konten' => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date_format:Y-m-d',
            'is_published' => 'sometimes|boolean',
            'gambar' => $this->imageRules(),
        ];
    }
}
