<?php

use App\Enums\DailyLogType;
use App\Enums\NoteRecipient;
use App\Enums\NoteSenderType;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\SessionNote;
use App\Models\User;

it('allows caregiver to log quick activities only for assigned children', function (): void {
    $caregiverA = User::factory()->caregiver()->create();
    $caregiverB = User::factory()->caregiver()->create();

    $childA = Child::factory()->for($caregiverA, 'caregiver')->create();
    $childB = Child::factory()->for($caregiverB, 'caregiver')->create();

    $sessionA = CareSession::factory()->for($childA)->create(['caregiver_id' => $caregiverA->id]);

    // Caregiver A sees child A, not child B
    $this->actingAs($caregiverA)
        ->get(route('caregiver.children.index'))
        ->assertOk()
        ->assertSee($childA->displayName())
        ->assertDontSee($childB->displayName());

    // Caregiver A can post a quick meal log for child A
    $this->actingAs($caregiverA)
        ->post(route('caregiver.children.logs.store', $childA), [
            'type' => DailyLogType::Meal->value,
            'details' => [
                'menu' => 'Sup ayam',
                'portion' => 'habis',
            ],
            'note' => 'Lahap sekali',
        ])
        ->assertSessionHas('success');

    expect($sessionA->dailyLogs()->count())->toBe(1);

    // Caregiver A cannot view or log for child B
    $this->actingAs($caregiverA)->get(route('caregiver.children.show', $childB))->assertForbidden();
    $this->actingAs($caregiverA)
        ->post(route('caregiver.children.logs.store', $childB), [
            'type' => DailyLogType::Note->value,
            'note' => 'Test',
        ])
        ->assertForbidden();
});

it('allows parents to access temporary session link, view pickup code, and send notes without login', function (): void {
    $caregiver = User::factory()->caregiver()->create();
    $child = Child::factory()->for($caregiver, 'caregiver')->create(['name' => 'Alya Zahra', 'nickname' => 'Alya']);
    $token = str_repeat('a', 64);

    $session = CareSession::factory()
        ->for($child)
        ->withToken($token)
        ->create([
            'caregiver_id' => $caregiver->id,
            'pickup_code' => '54321',
        ]);

    $response = $this->get(route('parent.session.show', ['token' => $token]));

    $response->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertSee('Alya Zahra');

    // Parent sends a note to caregiver
    $this->post(route('parent.session.notes.store', ['token' => $token]), [
        'recipient' => NoteRecipient::Caregiver->value,
        'body' => 'Tolong ingatkan minum air putih ya Kak.',
    ])->assertRedirect(route('parent.session.show', ['token' => $token, 'tab' => 'catatan']));

    $note = SessionNote::query()->where('care_session_id', $session->id)->first();
    expect($note)->not->toBeNull()
        ->and($note->sender_type)->toBe(NoteSenderType::Parent)
        ->and($note->recipient)->toBe(NoteRecipient::Caregiver);
});

it('returns 410 expired page when parent link is expired or invalid', function (): void {
    $expiredToken = str_repeat('b', 64);
    CareSession::factory()->withToken($expiredToken)->expired()->create();

    $this->get(route('parent.session.show', ['token' => $expiredToken]))
        ->assertStatus(410)
        ->assertSee('Link Sudah Tidak Berlaku');

    $this->get(route('parent.session.show', ['token' => 'invalid-token-123']))
        ->assertStatus(410)
        ->assertSee('Link Sudah Tidak Berlaku');
});
