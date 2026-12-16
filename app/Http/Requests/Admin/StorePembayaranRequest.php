<?php

namespace App\Http\Requests\Admin;

use App\Models\PendaftaranSiswa;
use App\Services\PembayaranService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori_pembayaran' => ['required', Rule::in(array_keys(PembayaranService::TAHAP))],
            'nominal' => ['required', 'integer', 'min:1'],
            'metode_bayar' => ['required', Rule::in(['tunai', 'transfer'])],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            /** @var PendaftaranSiswa $pendaftaran */
            $pendaftaran = $this->route('pendaftaran');
            $kategori = $this->input('kategori_pembayaran');
            $nominal = (int) $this->input('nominal');
            $existing = $pendaftaran->pembayaran()->pluck('kategori_pembayaran')->all();

            if (in_array($kategori, $existing, true)) {
                $validator->errors()->add('kategori_pembayaran', 'Kategori pembayaran ini sudah dicatat untuk pendaftar.');

                return;
            }

            if ($kategori !== 'pembayaran_1' && ! in_array('pembayaran_1', $existing, true)) {
                $validator->errors()->add('kategori_pembayaran', 'Pembayaran pertama harus dicatat lebih dahulu.');
            }

            $sisa = app(PembayaranService::class)->sisaTagihan($pendaftaran);

            if ($nominal > $sisa) {
                $validator->errors()->add('nominal', 'Nominal melebihi sisa tagihan (Rp'.number_format($sisa, 0, ',', '.').').');
            }

            if ($kategori === 'pembayaran_1' && $nominal < 100000) {
                $validator->errors()->add('nominal', 'Pembayaran pertama minimal Rp100.000.');
            }

            if ($kategori === 'cicilan_2' && $nominal >= $sisa) {
                $validator->errors()->add('nominal', 'Cicilan harus lebih kecil dari sisa tagihan; gunakan pelunasan untuk melunasi.');
            }

            if ($kategori === 'pelunasan' && $nominal !== $sisa) {
                $validator->errors()->add('nominal', 'Pelunasan harus tepat sama dengan sisa tagihan (Rp'.number_format($sisa, 0, ',', '.').').');
            }
        });
    }

    public function messages(): array
    {
        return [
            'kategori_pembayaran.required' => 'Kategori pembayaran wajib dipilih.',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.min' => 'Nominal harus lebih besar dari nol.',
            'metode_bayar.required' => 'Metode bayar wajib dipilih.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
            'tanggal_bayar.before_or_equal' => 'Tanggal bayar tidak boleh di masa depan.',
        ];
    }
}
