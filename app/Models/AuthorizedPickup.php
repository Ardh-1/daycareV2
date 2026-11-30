<?php

namespace App\Models;

use Database\Factories\AuthorizedPickupFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'child_id',
    'name',
    'relationship',
    'phone',
])]
class AuthorizedPickup extends Model
{
    /** @use HasFactory<AuthorizedPickupFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Child, $this>
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}
