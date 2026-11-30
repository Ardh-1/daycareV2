<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    public const array DEFAULTS = [
        'daycare_name' => 'Little Cloud Daycare',
        'daily_rate' => '150000',
        'normal_hours' => '8',
        'overtime_hourly_rate' => '25000',
        'opening_time' => '07:00',
    ];

    public static function getValue(string $key, ?string $default = null): string
    {
        $record = static::query()->where('key', $key)->first();

        if ($record !== null && $record->value !== null) {
            return $record->value;
        }

        return $default ?? (self::DEFAULTS[$key] ?? '');
    }

    public static function setValue(string $key, string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value],
        );
    }

    /**
     * @return array{daycare_name: string, daily_rate: float, normal_hours: int, overtime_hourly_rate: float, opening_time: string}
     */
    public static function billingConfig(): array
    {
        $rows = static::query()
            ->whereIn('key', array_keys(self::DEFAULTS))
            ->pluck('value', 'key');

        return [
            'daycare_name' => (string) ($rows['daycare_name'] ?? self::DEFAULTS['daycare_name']),
            'daily_rate' => (float) ($rows['daily_rate'] ?? self::DEFAULTS['daily_rate']),
            'normal_hours' => (int) ($rows['normal_hours'] ?? self::DEFAULTS['normal_hours']),
            'overtime_hourly_rate' => (float) ($rows['overtime_hourly_rate'] ?? self::DEFAULTS['overtime_hourly_rate']),
            'opening_time' => (string) ($rows['opening_time'] ?? self::DEFAULTS['opening_time']),
        ];
    }
}
