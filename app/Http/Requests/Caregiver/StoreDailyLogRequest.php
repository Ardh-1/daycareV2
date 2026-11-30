<?php

namespace App\Http\Requests\Caregiver;

use App\Enums\DailyLogType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDailyLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(DailyLogType::class)],
            'logged_at' => ['nullable', 'date_format:H:i'],
            'note' => ['nullable', 'string', 'max:2000', 'required_if:type,note'],
            'photo' => ['nullable', 'image', 'max:4096'],

            // Meal
            'details.menu' => ['nullable', 'string', 'max:255'],
            'details.portion' => ['nullable', 'string', Rule::in(['habis', 'setengah', 'sedikit', 'tidak_mau'])],

            // Sleep
            'details.started_at' => ['nullable', 'string', 'max:10'],
            'details.ended_at' => ['nullable', 'string', 'max:10'],

            // Toilet
            'details.kind' => ['nullable', 'string', Rule::in(['BAK', 'BAB'])],
            'details.condition' => ['nullable', 'string', Rule::in(['normal', 'cair', 'keras'])],
            'details.diaper_changed' => ['nullable', 'boolean'],

            // Medicine
            'details.medicine_name' => ['nullable', 'string', 'max:255'],
            'details.dosage' => ['nullable', 'string', 'max:100'],
            'details.time' => ['nullable', 'string', 'max:10'],
        ];
    }
}
