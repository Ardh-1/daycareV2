<?php

namespace App\Http\Requests\Admin;

use App\Enums\Gender;
use App\Enums\GuardianRelationship;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChildRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'nickname' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::enum(Gender::class)],
            'photo' => ['nullable', 'image', 'max:2048'],
            'allergies' => ['nullable', 'string', 'max:2000'],
            'medical_notes' => ['nullable', 'string', 'max:2000'],
            'caregiver_id' => ['nullable', 'integer', 'exists:users,id'],
            'is_active' => ['sometimes', 'boolean'],

            'guardians' => ['required', 'array', 'min:1'],
            'guardians.*.name' => ['required', 'string', 'max:255'],
            'guardians.*.relationship' => ['required', Rule::enum(GuardianRelationship::class)],
            'guardians.*.phone' => ['required', 'string', 'max:30'],
            'guardians.*.email' => ['nullable', 'email', 'max:255'],
            'guardians.*.address' => ['nullable', 'string', 'max:1000'],

            'authorized_pickups' => ['nullable', 'array'],
            'authorized_pickups.*.name' => ['required_with:authorized_pickups.*.phone', 'nullable', 'string', 'max:255'],
            'authorized_pickups.*.relationship' => ['required_with:authorized_pickups.*.name', 'nullable', 'string', 'max:100'],
            'authorized_pickups.*.phone' => ['required_with:authorized_pickups.*.name', 'nullable', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap anak wajib diisi.',
            'birth_date.required' => 'Tanggal lahir anak wajib diisi.',
            'guardians.required' => 'Minimal satu data orang tua/wali wajib diisi.',
            'guardians.*.name.required' => 'Nama orang tua/wali wajib diisi.',
            'guardians.*.phone.required' => 'Nomor telepon orang tua/wali wajib diisi.',
        ];
    }
}
