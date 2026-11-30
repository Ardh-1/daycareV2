<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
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
            'daycare_name' => ['required', 'string', 'max:120'],
            'daily_rate' => ['required', 'numeric', 'min:0'],
            'normal_hours' => ['required', 'integer', 'min:1', 'max:24'],
            'overtime_hourly_rate' => ['required', 'numeric', 'min:0'],
            'opening_time' => ['required', 'date_format:H:i'],
        ];
    }
}
