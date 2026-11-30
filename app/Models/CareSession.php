<?php

namespace App\Models;

use App\Enums\CareSessionStatus;
use Database\Factories\CareSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'child_id',
    'caregiver_id',
    'checked_in_at',
    'checked_in_by',
    'checked_out_at',
    'checked_out_by',
    'pickup_code',
    'pickup_code_attempts',
    'picked_up_by_name',
    'access_token_hash',
    'access_token_encrypted',
    'access_expires_at',
    'status',
])]
#[Hidden(['pickup_code', 'access_token_hash', 'access_token_encrypted'])]
class CareSession extends Model
{
    /** @use HasFactory<CareSessionFactory> */
    use HasFactory;

    public const int MAX_PICKUP_ATTEMPTS = 5;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'access_expires_at' => 'datetime',
            'pickup_code' => 'encrypted',
            'access_token_encrypted' => 'encrypted',
            'pickup_code_attempts' => 'integer',
            'status' => CareSessionStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Child, $this>
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function caregiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'caregiver_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function checkedInByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function checkedOutByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_out_by');
    }

    /**
     * @return HasOne<Invoice, $this>
     */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    /**
     * @return HasMany<DailyLog, $this>
     */
    public function dailyLogs(): HasMany
    {
        return $this->hasMany(DailyLog::class)->orderByDesc('logged_at');
    }

    /**
     * @return HasMany<SessionNote, $this>
     */
    public function notes(): HasMany
    {
        return $this->hasMany(SessionNote::class)->orderBy('created_at');
    }

    public function isActive(): bool
    {
        return $this->status === CareSessionStatus::Active;
    }

    public function isCompleted(): bool
    {
        return $this->status === CareSessionStatus::Completed;
    }

    public function isLocked(): bool
    {
        return $this->pickup_code_attempts >= self::MAX_PICKUP_ATTEMPTS;
    }

    public function remainingAttempts(): int
    {
        return max(0, self::MAX_PICKUP_ATTEMPTS - $this->pickup_code_attempts);
    }

    public function isLinkValid(): bool
    {
        if ($this->status === CareSessionStatus::Cancelled) {
            return false;
        }

        if ($this->access_expires_at === null) {
            return $this->isActive();
        }

        return now()->lessThanOrEqualTo($this->access_expires_at);
    }

    public function parentAccessUrl(): ?string
    {
        if (! $this->access_token_encrypted || ! $this->isLinkValid()) {
            return null;
        }

        return route('parent.session.show', ['token' => $this->access_token_encrypted]);
    }
}
