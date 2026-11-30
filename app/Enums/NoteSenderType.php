<?php

namespace App\Enums;

enum NoteSenderType: string
{
    case Parent = 'parent';
    case Admin = 'admin';
    case Caregiver = 'caregiver';

    public function label(): string
    {
        return match ($this) {
            self::Parent => 'Orang Tua',
            self::Admin => 'Admin',
            self::Caregiver => 'Caregiver',
        };
    }
}
