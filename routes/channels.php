<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('admin.dashboard', function (User $user): bool {
    return $user->is_active && $user->isAdmin();
});

Broadcast::channel('caregiver.{caregiverId}', function (User $user, int $caregiverId): bool {
    if (! $user->is_active) {
        return false;
    }

    return $user->isAdmin() || ($user->isCaregiver() && $user->id === $caregiverId);
});
