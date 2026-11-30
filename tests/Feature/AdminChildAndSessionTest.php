<?php

use App\Enums\CareSessionStatus;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\Guardian;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\User;

it('allows admin to create a child with guardians, allergies, and authorized pickups', function (): void {
    $admin = User::factory()->admin()->create();
    $caregiver = User::factory()->caregiver()->create();

    $response = $this->actingAs($admin)->post(route('admin.children.store'), [
        'name' => 'Budi Santoso',
        'nickname' => 'Budi',
        'birth_date' => '2023-05-10',
        'gender' => 'L',
        'allergies' => 'Kacang',
        'medical_notes' => 'Asma ringan',
        'caregiver_id' => $caregiver->id,
        'guardians' => [
            [
                'name' => 'Ibu Sari',
                'relationship' => 'ibu',
                'phone' => '08123456789',
                'email' => 'sari@example.com',
                'address' => 'Jl. Melati 1',
            ],
        ],
        'authorized_pickups' => [
            [
                'name' => 'Nenek Ratna',
                'relationship' => 'Nenek',
                'phone' => '081299998888',
            ],
        ],
    ]);

    $response->assertRedirect(route('admin.children.index'));

    $child = Child::query()->where('name', 'Budi Santoso')->first();
    expect($child)->not->toBeNull()
        ->and($child->allergies)->toBe('Kacang')
        ->and($child->guardians)->toHaveCount(1)
        ->and($child->authorizedPickups)->toHaveCount(1);
});

it('validates required child and guardian fields', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.children.store'), [
            'name' => '',
            'guardians' => [],
        ])
        ->assertSessionHasErrors(['name', 'birth_date', 'gender', 'guardians']);
});

it('checks in a child, prevents double check-in, verifies 5-digit pickup code, and creates invoice', function (): void {
    $admin = User::factory()->admin()->create();
    $caregiver = User::factory()->caregiver()->create();
    $child = Child::factory()->for($caregiver, 'caregiver')->create();
    Guardian::factory()->for($child)->create(['name' => 'Ibu Sari']);

    Setting::setValue('daily_rate', '150000');
    Setting::setValue('normal_hours', '8');
    Setting::setValue('overtime_hourly_rate', '25000');

    // Check-in
    $this->actingAs($admin)
        ->post(route('admin.children.check-in', $child))
        ->assertRedirect();

    $session = $child->activeSession()->first();
    expect($session)->not->toBeNull()
        ->and($session->pickup_code)->toMatch('/^\d{5}$/')
        ->and($session->isLinkValid())->toBeTrue();

    // Prevent double check-in
    $this->actingAs($admin)
        ->post(route('admin.children.check-in', $child))
        ->assertSessionHas('error');

    // Simulate 9h 10m stay -> 2h overtime -> Rp200.000
    $session->update(['checked_in_at' => now()->subMinutes(550)]);

    // Verify pickup with correct 5-digit code
    $verifyResponse = $this->actingAs($admin)
        ->post(route('admin.sessions.pickup.verify', $session), [
            'picked_up_by_name' => 'Ibu Sari',
            'pickup_code' => $session->pickup_code,
        ]);

    $invoice = Invoice::query()->where('care_session_id', $session->id)->first();
    expect($invoice)->not->toBeNull()
        ->and((float) $invoice->total_amount)->toBe(200000.0)
        ->and($invoice->overtime_hours)->toBe(2)
        ->and($invoice->status)->toBe(InvoiceStatus::Unpaid);

    $verifyResponse->assertRedirect(route('admin.invoices.show', $invoice));

    $session->refresh();
    expect($session->status)->toBe(CareSessionStatus::Completed)
        ->and($session->picked_up_by_name)->toBe('Ibu Sari')
        ->and($session->access_expires_at)->not->toBeNull();

    // Admin marks invoice paid
    $this->actingAs($admin)
        ->post(route('admin.invoices.mark-paid', $invoice), [
            'payment_method' => PaymentMethod::Transfer->value,
        ])
        ->assertSessionHas('success');

    $invoice->refresh();
    expect($invoice->isPaid())->toBeTrue()
        ->and($invoice->payment_method)->toBe(PaymentMethod::Transfer)
        ->and($invoice->confirmed_by)->toBe($admin->id);
});

it('locks pickup verification after 5 wrong attempts and unlocks after regenerating code', function (): void {
    $admin = User::factory()->admin()->create();
    $session = CareSession::factory()->create([
        'pickup_code' => '12345',
        'pickup_code_attempts' => 0,
    ]);

    for ($i = 0; $i < 5; $i++) {
        $this->actingAs($admin)
            ->post(route('admin.sessions.pickup.verify', $session), [
                'picked_up_by_name' => 'Ibu Sari',
                'pickup_code' => '99999',
            ])
            ->assertSessionHasErrors('pickup_code');
    }

    $session->refresh();
    expect($session->isLocked())->toBeTrue();

    // Even the right code is rejected while locked
    $this->actingAs($admin)
        ->post(route('admin.sessions.pickup.verify', $session), [
            'picked_up_by_name' => 'Ibu Sari',
            'pickup_code' => '12345',
        ])
        ->assertSessionHasErrors('pickup_code');

    // Regenerate code unlocks
    $this->actingAs($admin)
        ->post(route('admin.sessions.regenerate-code', $session))
        ->assertSessionHas('success');

    $session->refresh();
    expect($session->isLocked())->toBeFalse()
        ->and($session->pickup_code_attempts)->toBe(0);
});
