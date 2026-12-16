<?php

namespace App\Http\Requests\Public;

use App\Models\GelombangPpdb;
use App\Models\PendaftaranSiswa;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePendaftaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Public registration, no auth required
    }

    /**
     * Prepare the data for validation.
     * Normalize phone number: remove ', spaces, hyphens, convert +62/62 to 08
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('no_hp_wa')) {
            $phone = $this->input('no_hp_wa');

            // Remove leading single quote, spaces, hyphens
            $phone = str_replace(["'", ' ', '-'], '', $phone);

            // Convert +62 or 62 prefix to 08 (0 + local digits)
            if (str_starts_with($phone, '+62')) {
                $phone = '0' . substr($phone, 3);
            } elseif (str_starts_with($phone, '62')) {
                $phone = '0' . substr($phone, 2);
            }

            $this->merge(['no_hp_wa' => $phone]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $activeTahunAjaran = TahunAjaran::where('is_active', true)->first();
        $referenceDate = $activeTahunAjaran ? $this->getReferenceDate($activeTahunAjaran) : null;

        return [
            // Child data
            'kelompok_belajar' => ['required', Rule::in(['A', 'B'])],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nama_panggilan' => ['required', 'string', 'max:255'],
            'nik_anak' => [
                'required',
                'digits:16',
                Rule::unique('pendaftaran_siswa', 'nik_anak')
                    ->where(function ($query) use ($activeTahunAjaran) {
                        // is_active = NULL marks a soft-deleted row, which must not block re-registration.
                        $query->where('is_active', 1);
                        if ($activeTahunAjaran) {
                            $query->where('tahun_ajaran_id', $activeTahunAjaran->id);
                        }
                    }),
            ],
            'no_akta_lahir' => ['required', 'string', 'max:50'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => [
                'required',
                'date',
                $referenceDate ? "before_or_equal:{$referenceDate}" : 'before_or_equal:' . now()->subYears(4)->format('Y-m-d'),
            ],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'anak_ke' => ['required', 'integer', 'min:1'],
            'jumlah_saudara' => ['required', 'integer', 'min:0', 'max:20'],
            'alamat_lengkap' => ['required', 'string'],
            'ukuran_seragam' => ['required', Rule::in(['S', 'M', 'L', 'XL', 'XXL'])],
            'persetujuan_data' => ['required', 'accepted'],

            // Parent data
            'no_kk' => ['required', 'digits:16'],
            'nama_ayah' => ['required', 'string', 'max:255'],
            'nik_ayah' => ['required', 'digits:16'],
            'pekerjaan_ayah' => ['required', 'string', 'max:100'],
            'penghasilan_ayah' => ['required', Rule::in(['<1jt', '1-2jt', '2-3jt', '3-5jt', '>5jt'])],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'nik_ibu' => ['required', 'digits:16'],
            'pekerjaan_ibu' => ['required', 'string', 'max:100'],
            'penghasilan_ibu' => ['required', Rule::in(['<1jt', '1-2jt', '2-3jt', '3-5jt', '>5jt'])],
            'no_hp_wa' => ['required', 'string', 'starts_with:08', 'min:10', 'max:13'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        $activeTahunAjaran = TahunAjaran::where('is_active', true)->first();
        $tahunAcuan = $activeTahunAjaran ? substr($activeTahunAjaran->nama_tahun, 0, 4) : date('Y');

        return [
            'kelompok_belajar.in' => 'Kelas harus A atau B.',
            'nik_anak.digits' => 'NIK anak harus 16 digit.',
            'nik_anak.unique' => 'NIK anak sudah terdaftar pada tahun ajaran ini.',
            'no_kk.digits' => 'Nomor KK harus 16 digit.',
            'nik_ayah.digits' => 'NIK ayah harus 16 digit.',
            'nik_ibu.digits' => 'NIK ibu harus 16 digit.',
            'tanggal_lahir.before_or_equal' => 'Usia minimal 4 tahun per 1 Juli ' . $tahunAcuan,
            'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',
            'ukuran_seragam.in' => 'Ukuran seragam harus S, M, L, XL, atau XXL.',
            'penghasilan_ayah.in' => 'Penghasilan ayah tidak valid.',
            'penghasilan_ibu.in' => 'Penghasilan ibu tidak valid.',
            'no_hp_wa.starts_with' => 'Nomor HP harus diawali dengan 08.',
            'no_hp_wa.min' => 'Nomor HP minimal 10 digit.',
            'no_hp_wa.max' => 'Nomor HP maksimal 13 digit.',
            'persetujuan_data.accepted' => 'Persetujuan penggunaan data wajib dicentang.',
            'jumlah_saudara.min' => 'Jumlah saudara tidak boleh negatif.',
            'jumlah_saudara.max' => 'Jumlah saudara maksimal 20.',
        ];
    }

    /**
     * Get the reference date for age validation (July 1 of academic year start year - 48 months).
     */
    protected function getReferenceDate(TahunAjaran $tahunAjaran): string
    {
        $year = (int) substr($tahunAjaran->nama_tahun, 0, 4);
        return date('Y-m-d', strtotime("{$year}-07-01 -48 months"));
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Check if selected class is open
            $this->validateClassAvailability($validator);

            // Check if there's an open wave
            $this->validateOpenWave($validator);
        });
    }

    /**
     * Validate that the selected class has available seats.
     */
    private function validateClassAvailability($validator): void
    {
        $kelompokBelajar = $this->input('kelompok_belajar');
        $activeTahunAjaran = TahunAjaran::where('is_active', true)->first();

        if ($activeTahunAjaran && $kelompokBelajar) {
            $classFlag = $kelompokBelajar === 'A' ? 'kelas_a_buka' : 'kelas_b_buka';

            if (! $activeTahunAjaran->{$classFlag}) {
                $validator->errors()->add(
                    'kelompok_belajar',
                    "Kelas {$kelompokBelajar} sudah penuh"
                );
            }
        }
    }

    /**
     * Validate that there's an open wave for the active academic year.
     */
    private function validateOpenWave($validator): void
    {
        $activeTahunAjaran = TahunAjaran::where('is_active', true)->first();

        if ($activeTahunAjaran) {
            $today = now()->format('Y-m-d');
            $openWave = GelombangPpdb::where('tahun_ajaran_id', $activeTahunAjaran->id)
                ->where('status_buka', true)
                ->where('tanggal_mulai', '<=', $today)
                ->where('tanggal_selesai', '>=', $today)
                ->first();

            if (! $openWave) {
                $validator->errors()->add(
                    'base',
                    'Belum ada gelombang pendaftaran yang dibuka'
                );
            } else {
                // Store the wave ID for later use in controller
                $this->merge(['gelombang_id' => $openWave->id]);
            }
        }
    }
}