<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Models\CareSession;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'care_session_id' => CareSession::factory()->completed(),
            'duration_minutes' => 480,
            'daily_rate' => 150000,
            'normal_hours' => 8,
            'overtime_hourly_rate' => 25000,
            'overtime_hours' => 0,
            'overtime_amount' => 0,
            'total_amount' => 150000,
            'status' => InvoiceStatus::Unpaid,
            'payment_method' => null,
            'paid_at' => null,
            'confirmed_by' => null,
        ];
    }

    public function paid(PaymentMethod $method = PaymentMethod::Cash): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InvoiceStatus::Paid,
            'payment_method' => $method,
            'paid_at' => now(),
            'confirmed_by' => User::factory()->admin(),
        ]);
    }
}
