<?php

namespace App\Enums;

enum CareSessionStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Hadir',
            self::Completed => 'Dijemput',
            self::Cancelled => 'Dibatalkan',
        };
    }
}
