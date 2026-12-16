<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusBerkasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status_berkas' => ['required', Rule::in(['belum_dicek', 'kurang_berkas', 'lengkap'])],
            'catatan_kekurangan' => ['required_if:status_berkas,kurang_berkas', 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status_berkas.required' => 'Status berkas wajib dipilih.',
            'status_berkas.in' => 'Status berkas tidak valid.',
            'catatan_kekurangan.required_if' => 'Catatan kekurangan wajib diisi bila berkas kurang.',
        ];
    }
}
