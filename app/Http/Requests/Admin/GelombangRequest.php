<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GelombangRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'tanggal_mulai' => 'required|date_format:Y-m-d|after_or_equal:1000-01-01',
            'tanggal_selesai' => 'required|date_format:Y-m-d|after_or_equal:tanggal_mulai',
            'status_buka' => 'sometimes|boolean',
        ];
    }
}
