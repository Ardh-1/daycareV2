<?php

namespace App\Models;

use App\Enums\DailyLogType;
use Database\Factories\DailyLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'care_session_id',
    'user_id',
    'type',
    'details',
    'note',
    'photo_path',
    'logged_at',
])]
class DailyLog extends Model
{
    /** @use HasFactory<DailyLogFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => DailyLogType::class,
            'details' => 'array',
            'logged_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<CareSession, $this>
     */
    public function careSession(): BelongsTo
    {
        return $this->belongsTo(CareSession::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return Storage::disk('public')->url($this->photo_path);
    }

    public function summaryText(): string
    {
        $details = $this->details ?? [];

        return match ($this->type) {
            DailyLogType::Meal => trim(implode(' · ', array_filter([
                $details['menu'] ?? null,
                isset($details['portion']) ? 'Porsi: '.str_replace('_', ' ', (string) $details['portion']) : null,
            ]))),
            DailyLogType::Sleep => trim(implode(' – ', array_filter([
                $details['started_at'] ?? null,
                $details['ended_at'] ?? 'sedang tidur',
            ]))),
            DailyLogType::Toilet => trim(implode(' · ', array_filter([
                $details['kind'] ?? null,
                isset($details['condition']) ? 'Kondisi: '.$details['condition'] : null,
                ! empty($details['diaper_changed']) ? 'Ganti popok' : null,
            ]))),
            DailyLogType::Medicine => trim(implode(' · ', array_filter([
                $details['medicine_name'] ?? null,
                $details['dosage'] ?? null,
                $details['time'] ?? null,
            ]))),
            DailyLogType::Note => '',
        };
    }
}
