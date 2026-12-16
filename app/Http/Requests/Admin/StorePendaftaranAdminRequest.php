<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Public\StorePendaftaranRequest;
use App\Models\TahunAjaran;
use Illuminate\Validation\Rule;

/**
 * Walk-in (offline) registration. Reuses the public rules, messages and phone
 * normalization; only the academic year/wave inputs and the age reference date differ.
 * Class availability and open-wave gating from the public form does not apply here.
 */
class StorePendaftaranAdminRequest extends StorePendaftaranRequest
{
    public function rules(): array
    {
        $tahun = $this->tahunAjaran();
        $rules = parent::rules();

        unset($rules['persetujuan_data']);

        $rules['tahun_ajaran_id'] = ['required', 'integer', Rule::exists('tahun_ajaran', 'id')];
        $rules['gelombang_id'] = [
            'required',
            'integer',
            Rule::exists('gelombang_ppdb', 'id')->where('tahun_ajaran_id', $this->input('tahun_ajaran_id')),
        ];
        $rules['tanggal_lahir'] = [
            'required',
            'date',
            $tahun ? 'before_or_equal:'.$this->getReferenceDate($tahun) : 'before_or_equal:'.now()->subYears(4)->format('Y-m-d'),
        ];
        $rules['nik_anak'] = ['required', 'digits:16', $this->uniqueNik($tahun)];

        return $rules;
    }

    public function messages(): array
    {
        $messages = parent::messages();
        $tahun = $this->tahunAjaran();

        if ($tahun) {
            $messages['tanggal_lahir.before_or_equal'] = 'Usia minimal 4 tahun per 1 Juli '.substr($tahun->nama_tahun, 0, 4);
        }

        return $messages;
    }

    public function withValidator($validator): void
    {
        // Walk-in entries bypass the public "class open" and "open wave" checks on purpose.
    }

    protected function tahunAjaran(): ?TahunAjaran
    {
        return TahunAjaran::find($this->input('tahun_ajaran_id'));
    }

    protected function uniqueNik(?TahunAjaran $tahun, ?int $ignoreId = null)
    {
        return Rule::unique('pendaftaran_siswa', 'nik_anak')
            ->where(fn ($query) => $query
                ->where('is_active', 1)
                ->when($tahun, fn ($q) => $q->where('tahun_ajaran_id', $tahun->id)))
            ->ignore($ignoreId);
    }
}
