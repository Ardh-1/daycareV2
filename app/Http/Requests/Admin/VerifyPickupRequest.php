<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VerifyPickupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'picked_up_by_name' => ['required', 'string', 'max:255'],
            'pickup_code' => ['required', 'digits:5'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'picked_up_by_name.required' => 'Pilih penjemput terlebih dahulu.',
            'pickup_code.required' => 'Kode verifikasi 5 digit wajib diisi.',
            'pickup_code.digits' => 'Kode verifikasi harus terdiri dari 5 digit angka.',
        ];
    }
}
