<?php

namespace App\Http\Requests\Admin;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TahunAjaranRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama_tahun' => [
                'bail', 'required', 'string', 'regex:/^[1-9]\d{3}\/\d{4}$/D',
                function (string $attribute, string $value, Closure $fail) {
                    [$start, $end] = explode('/', $value);
                    if ((int) $start < 1001 || (int) $end !== (int) $start + 1) {
                        $fail('Gunakan dua tahun berurutan, misalnya 2028/2029.');
                    }
                },
                Rule::unique('tahun_ajaran', 'nama_tahun')->ignore($this->route('tahun_ajaran')),
            ],
            'kuota_kelas_a' => 'required|integer|min:0|max:2147483647',
            'kuota_kelas_b' => 'required|integer|min:0|max:2147483647',
            'total_biaya' => 'required|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
