<?php

namespace App\Policies;

use App\Models\Child;
use App\Models\User;

class ChildPolicy
{
    public function view(User $user, Child $child): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isCaregiver() && $child->caregiver_id === $user->id;
    }

    public function log(User $user, Child $child): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isCaregiver() && $child->caregiver_id === $user->id;
    }
}
