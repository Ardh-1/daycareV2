<?php

use App\Services\BillingCalculator;
use Carbon\CarbonImmutable;

it('calculates daily rate with zero overtime when duration is within normal hours', function (): void {
    $calculator = new BillingCalculator;
    $in = CarbonImmutable::parse('2026-11-27 08:00:00');
    $out = CarbonImmutable::parse('2026-11-27 14:30:00');

    $result = $calculator->calculate($in, $out, 150000, 8, 25000);

    expect($result['duration_minutes'])->toBe(390)
        ->and($result['overtime_hours'])->toBe(0)
        ->and($result['overtime_amount'])->toBe(0.0)
        ->and($result['total_amount'])->toBe(150000.0);
});

it('charges zero overtime at the exact normal hours boundary', function (): void {
    $calculator = new BillingCalculator;
    $in = CarbonImmutable::parse('2026-11-27 08:00:00');
    $out = CarbonImmutable::parse('2026-11-27 16:00:00');

    $result = $calculator->calculate($in, $out, 150000, 8, 25000);

    expect($result['duration_minutes'])->toBe(480)
        ->and($result['overtime_hours'])->toBe(0)
        ->and($result['total_amount'])->toBe(150000.0);
});

it('rounds up 1 minute past normal hours to 1 full overtime hour', function (): void {
    $calculator = new BillingCalculator;
    $in = CarbonImmutable::parse('2026-11-27 08:00:00');
    $out = CarbonImmutable::parse('2026-11-27 16:01:00');

    $result = $calculator->calculate($in, $out, 150000, 8, 25000);

    expect($result['duration_minutes'])->toBe(481)
        ->and($result['overtime_hours'])->toBe(1)
        ->and($result['overtime_amount'])->toBe(25000.0)
        ->and($result['total_amount'])->toBe(175000.0);
});

it('calculates multiple overtime hours with ceiling rounding', function (): void {
    $calculator = new BillingCalculator;
    $in = CarbonImmutable::parse('2026-11-27 07:30:00');
    $out = CarbonImmutable::parse('2026-11-27 16:40:00');

    $result = $calculator->calculate($in, $out, 150000, 8, 25000);

    expect($result['duration_minutes'])->toBe(550)
        ->and($result['overtime_hours'])->toBe(2)
        ->and($result['overtime_amount'])->toBe(50000.0)
        ->and($result['total_amount'])->toBe(200000.0);
});
