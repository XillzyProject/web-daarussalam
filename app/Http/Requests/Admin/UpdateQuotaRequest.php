<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'kelas' => ['required', 'string', 'in:A,B'],
            'kuota' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ];
    }

    public function messages(): array
    {
        return [
            'kelas.*' => 'Pilih kelas A atau B.',
            'kuota.*' => 'Kuota harus berupa bilangan bulat antara 0 dan 2147483647.',
        ];
    }
}
