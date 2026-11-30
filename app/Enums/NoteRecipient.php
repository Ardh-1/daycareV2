<?php

namespace App\Enums;

enum NoteRecipient: string
{
    case Admin = 'admin';
    case Caregiver = 'caregiver';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Caregiver => 'Caregiver',
        };
    }
}
