<?php

namespace App\Models;

use App\Enums\CareSessionStatus;
use App\Enums\Gender;
use Database\Factories\ChildFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'nickname',
    'birth_date',
    'gender',
    'photo_path',
    'allergies',
    'medical_notes',
    'caregiver_id',
    'is_active',
])]
class Child extends Model
{
    /** @use HasFactory<ChildFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'gender' => Gender::class,
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function caregiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'caregiver_id');
    }

    /**
     * @return HasMany<Guardian, $this>
     */
    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }

    /**
     * @return HasMany<AuthorizedPickup, $this>
     */
    public function authorizedPickups(): HasMany
    {
        return $this->hasMany(AuthorizedPickup::class);
    }

    /**
     * @return HasMany<CareSession, $this>
     */
    public function careSessions(): HasMany
    {
        return $this->hasMany(CareSession::class);
    }

    /**
     * @return HasOne<CareSession, $this>
     */
    public function activeSession(): HasOne
    {
        return $this->hasOne(CareSession::class)
            ->where('status', CareSessionStatus::Active)
            ->latestOfMany('checked_in_at');
    }

    /**
     * @return HasOne<CareSession, $this>
     */
    public function latestSession(): HasOne
    {
        return $this->hasOne(CareSession::class)->latestOfMany('checked_in_at');
    }

    /**
     * @return HasManyThrough<Invoice, CareSession, $this>
     */
    public function invoices(): HasManyThrough
    {
        return $this->hasManyThrough(Invoice::class, CareSession::class);
    }

    /**
     * @return HasManyThrough<DailyLog, CareSession, $this>
     */
    public function dailyLogs(): HasManyThrough
    {
        return $this->hasManyThrough(DailyLog::class, CareSession::class);
    }

    /**
     * @return HasManyThrough<SessionNote, CareSession, $this>
     */
    public function sessionNotes(): HasManyThrough
    {
        return $this->hasManyThrough(SessionNote::class, CareSession::class);
    }

    /**
     * @param  Builder<Child>  $query
     * @return Builder<Child>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function displayName(): string
    {
        return $this->nickname ?: $this->name;
    }

    public function ageLabel(): string
    {
        $diff = $this->birth_date->diff(now());

        if ($diff->y >= 1) {
            return $diff->m > 0 ? "{$diff->y} th {$diff->m} bln" : "{$diff->y} th";
        }

        return max(1, $diff->m).' bln';
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return Storage::disk('public')->url($this->photo_path);
    }

    public function hasHealthAlerts(): bool
    {
        return filled($this->allergies) || filled($this->medical_notes);
    }

    /**
     * @return array<int, array{name: string, label: string}>
     */
    public function pickupCandidates(): array
    {
        $candidates = [];

        foreach ($this->guardians as $guardian) {
            $candidates[] = [
                'name' => $guardian->name,
                'label' => "{$guardian->name} ({$guardian->relationship->label()})",
            ];
        }

        foreach ($this->authorizedPickups as $pickup) {
            $candidates[] = [
                'name' => $pickup->name,
                'label' => "{$pickup->name} ({$pickup->relationship})",
            ];
        }

        return $candidates;
    }
}
