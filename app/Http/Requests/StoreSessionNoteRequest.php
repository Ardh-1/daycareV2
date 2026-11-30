<?php

namespace App\Http\Requests;

use App\Enums\NoteRecipient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSessionNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:2000'],
            'recipient' => ['sometimes', Rule::enum(NoteRecipient::class)],
            'parent_id' => ['nullable', 'integer', 'exists:session_notes,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => 'Pesan catatan tidak boleh kosong.',
        ];
    }
}
