<?php

namespace App\Models;

use App\Enums\NoteRecipient;
use App\Enums\NoteSenderType;
use Database\Factories\SessionNoteFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'care_session_id',
    'parent_id',
    'sender_type',
    'sender_user_id',
    'recipient',
    'body',
    'read_at',
])]
class SessionNote extends Model
{
    /** @use HasFactory<SessionNoteFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sender_type' => NoteSenderType::class,
            'recipient' => NoteRecipient::class,
            'read_at' => 'datetime',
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
     * @return BelongsTo<SessionNote, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * @return HasMany<SessionNote, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('created_at');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function senderUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_user_id');
    }

    public function senderName(): string
    {
        if ($this->sender_type === NoteSenderType::Parent) {
            return 'Orang Tua';
        }

        return $this->senderUser?->name ?? $this->sender_type->label();
    }
}
