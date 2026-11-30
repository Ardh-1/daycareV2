<?php

use App\Enums\DailyLogType;
use App\Enums\NoteRecipient;
use App\Events\CareSessionUpdated;
use App\Events\DailyLogCreated;
use App\Events\SessionNoteCreated;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Support\Facades\Event;

it('dispatches CareSessionUpdated on check-in and pickup verification', function (): void {
    Event::fake([CareSessionUpdated::class]);

    $admin = User::factory()->admin()->create();
    $caregiver = User::factory()->caregiver()->create();
    $child = Child::factory()->for($caregiver, 'caregiver')->create();
    Guardian::factory()->for($child)->create(['name' => 'Ibu Sari']);

    $this->actingAs($admin)
        ->post(route('admin.children.check-in', $child))
        ->assertRedirect();

    $session = $child->activeSession()->firstOrFail();

    Event::assertDispatched(CareSessionUpdated::class, function (CareSessionUpdated $event) use ($session, $caregiver): bool {
        $channels = array_map(fn ($ch) => $ch->name, $event->broadcastOn());

        return $event->action === 'checked_in'
            && $event->sessionId === $session->id
            && in_array('private-admin.dashboard', $channels, true)
            && in_array("private-caregiver.{$caregiver->id}", $channels, true)
            && in_array("session.{$session->access_token_hash}", $channels, true);
    });

    $this->actingAs($admin)
        ->post(route('admin.sessions.pickup.verify', $session), [
            'picked_up_by_name' => 'Ibu Sari',
            'pickup_code' => $session->pickup_code,
        ])
        ->assertRedirect();

    Event::assertDispatched(CareSessionUpdated::class, fn (CareSessionUpdated $e): bool => $e->action === 'checked_out');
});

it('dispatches DailyLogCreated when caregiver adds a quick log', function (): void {
    Event::fake([DailyLogCreated::class]);

    $caregiver = User::factory()->caregiver()->create();
    $child = Child::factory()->for($caregiver, 'caregiver')->create();
    $session = CareSession::factory()->for($child)->create(['caregiver_id' => $caregiver->id]);

    $this->actingAs($caregiver)
        ->post(route('caregiver.children.logs.store', $child), [
            'type' => DailyLogType::Meal->value,
            'details' => ['menu' => 'Bubur', 'portion' => 'habis'],
        ])
        ->assertSessionHas('success');

    Event::assertDispatched(DailyLogCreated::class, fn (DailyLogCreated $e): bool => $e->sessionId === $session->id && $e->type === 'meal');
});

it('dispatches SessionNoteCreated when parent sends a note via temporary link', function (): void {
    Event::fake([SessionNoteCreated::class]);

    $caregiver = User::factory()->caregiver()->create();
    $child = Child::factory()->for($caregiver, 'caregiver')->create();
    $token = str_repeat('z', 64);
    $session = CareSession::factory()->for($child)->withToken($token)->create(['caregiver_id' => $caregiver->id]);

    $this->post(route('parent.session.notes.store', ['token' => $token]), [
        'recipient' => NoteRecipient::Caregiver->value,
        'body' => 'Halo Kak, tolong cek suhu badannya ya.',
    ])->assertRedirect();

    Event::assertDispatched(SessionNoteCreated::class, fn (SessionNoteCreated $e): bool => $e->sessionId === $session->id && $e->recipient === 'caregiver');
});

