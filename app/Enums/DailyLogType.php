<?php

namespace App\Enums;

enum DailyLogType: string
{
    case Meal = 'meal';
    case Sleep = 'sleep';
    case Toilet = 'toilet';
    case Medicine = 'medicine';
    case Note = 'note';

    public function label(): string
    {
        return match ($this) {
            self::Meal => 'Makan',
            self::Sleep => 'Tidur',
            self::Toilet => 'Buang Air',
            self::Medicine => 'Minum Obat',
            self::Note => 'Catatan',
        };
    }

    public function emoji(): string
    {
        return match ($this) {
            self::Meal => '🍽️',
            self::Sleep => '😴',
            self::Toilet => '🚽',
            self::Medicine => '💊',
            self::Note => '📝',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Meal => 'bg-peach-100 text-peach-800 border-peach-200',
            self::Sleep => 'bg-lavender-100 text-lavender-800 border-lavender-200',
            self::Toilet => 'bg-sky-100 text-sky-800 border-sky-200',
            self::Medicine => 'bg-rose-100 text-rose-800 border-rose-200',
            self::Note => 'bg-butter-100 text-butter-800 border-butter-200',
        };
    }
}
