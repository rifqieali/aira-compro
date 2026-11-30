<?php

namespace App\Http\Requests;

use App\Models\IspPackage;
use App\Rules\TurnstileToken;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * "mitra" (ISP partnership) or "warga" (Wifi registration); anything else counts as the default.
     */
    public function mode(): string
    {
        return $this->input('jenis') === 'warga' ? 'warga' : 'mitra';
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('phone'))) {
            $this->merge(['phone' => preg_replace('/[\s\-().]/', '', $this->input('phone'))]);
        }
    }

    /**
     * Only the fields of the chosen mode are validated, so the other mode's fields are never stored.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $common = [
            'jenis' => ['required', Rule::in(['mitra', 'warga'])],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', $this->phoneRule()],
            'email' => ['nullable', 'email', 'max:255'],
            'cf-turnstile-response' => [Rule::requiredIf(filled(config('services.turnstile.secret_key'))), new TurnstileToken],
        ];

        if ($this->mode() === 'warga') {
            return $common + [
                'install_address' => ['required', 'string', 'max:500'],
                'district' => ['required', 'string', 'max:255'],
                'village' => ['required', 'string', 'max:255'],
                'selected_package_name' => ['nullable', 'string', Rule::in(IspPackage::active()->pluck('name'))],
                'notes' => ['nullable', 'string', 'max:2000'],
            ];
        }

        return $common + [
            'company_name' => ['required', 'string', 'max:255'],
            'role_title' => ['required', 'string', 'max:255'],
            'target_area' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Digits only, optionally prefixed with +62, 10 to 14 digits in total.
     */
    private function phoneRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $digits = strlen((string) preg_replace('/\D/', '', (string) $value));

            if (! preg_match('/^(?:\+62)?\d+$/', (string) $value) || $digits < 10 || $digits > 14) {
                $fail('Nomor WhatsApp / telepon hanya boleh berisi angka (boleh diawali +62 atau 08) sepanjang 10 sampai 14 digit.');
            }
        };
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => 'Selesaikan verifikasi keamanan terlebih dahulu.',
            'email' => ':attribute harus berupa alamat email yang valid.',
            'max.string' => ':attribute maksimal :max karakter.',
            'selected_package_name.in' => 'Paket yang dipilih tidak tersedia.',
            'jenis.in' => 'Jenis pengajuan tidak dikenal.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'Nama Lengkap',
            'phone' => 'Nomor WhatsApp / Telepon',
            'email' => 'Alamat Email',
            'company_name' => 'Nama Perusahaan / Organisasi',
            'role_title' => 'Jabatan',
            'target_area' => 'Wilayah yang Diminati',
            'message' => 'Pesan',
            'install_address' => 'Alamat Pemasangan Lengkap',
            'district' => 'Kecamatan',
            'village' => 'Desa / Kelurahan',
            'selected_package_name' => 'Paket Pilihan',
            'notes' => 'Catatan Tambahan',
            'cf-turnstile-response' => 'Verifikasi keamanan',
        ];
    }
}
