<?php

use App\Enums\CareSessionStatus;
use App\Enums\DailyLogType;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\DailyLog;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

it('allows admin to permanently delete an inactive child and its stored photos', function (): void {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $caregiver = User::factory()->caregiver()->create();

    Storage::disk('public')->put('children/budi.jpg', 'child-photo');
    Storage::disk('public')->put('logs/meal.jpg', 'log-photo');

    $child = Child::factory()->for($caregiver, 'caregiver')->create([
        'is_active' => false,
        'photo_path' => 'children/budi.jpg',
    ]);

    Guardian::factory()->for($child)->create();

    $session = CareSession::factory()->create([
        'child_id' => $child->id,
        'caregiver_id' => $caregiver->id,
        'status' => CareSessionStatus::Completed,
    ]);

    DailyLog::query()->create([
        'care_session_id' => $session->id,
        'user_id' => $caregiver->id,
        'type' => DailyLogType::Meal,
        'note' => 'Makan siang',
        'photo_path' => 'logs/meal.jpg',
        'logged_at' => now()->subHour(),
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.children.destroy', $child))
        ->assertRedirect(route('admin.children.index', ['status' => 'inactive']))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('children', ['id' => $child->id]);
    $this->assertDatabaseMissing('guardians', ['child_id' => $child->id]);
    $this->assertDatabaseMissing('care_sessions', ['id' => $session->id]);
    $this->assertDatabaseMissing('daily_logs', ['care_session_id' => $session->id]);

    Storage::disk('public')->assertMissing('children/budi.jpg');
    Storage::disk('public')->assertMissing('logs/meal.jpg');
});

it('prevents admin from deleting an active child', function (): void {
    $admin = User::factory()->admin()->create();
    $child = Child::factory()->create(['is_active' => true]);

    $this->actingAs($admin)
        ->delete(route('admin.children.destroy', $child))
        ->assertRedirect()
        ->assertSessionHas('error');

    $this->assertDatabaseHas('children', ['id' => $child->id]);
});

it('allows admin to delete a caregiver and unassigns their children without deleting sessions', function (): void {
    $admin = User::factory()->admin()->create();
    $caregiver = User::factory()->caregiver()->create();
    $child = Child::factory()->for($caregiver, 'caregiver')->create();
    $session = CareSession::factory()->create([
        'child_id' => $child->id,
        'caregiver_id' => $caregiver->id,
        'status' => CareSessionStatus::Completed,
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.caregivers.destroy', $caregiver))
        ->assertRedirect(route('admin.caregivers.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('users', ['id' => $caregiver->id]);
    $this->assertDatabaseHas('children', ['id' => $child->id, 'caregiver_id' => null]);
    $this->assertDatabaseHas('care_sessions', ['id' => $session->id, 'caregiver_id' => null]);
});

it('prevents deleting an admin user via the caregiver delete endpoint', function (): void {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('admin.caregivers.destroy', $otherAdmin))
        ->assertNotFound();

    $this->assertDatabaseHas('users', ['id' => $otherAdmin->id]);
});

it('forbids non-admin users from deleting children or caregivers', function (): void {
    $caregiver = User::factory()->caregiver()->create();
    $otherCaregiver = User::factory()->caregiver()->create();
    $inactiveChild = Child::factory()->create(['is_active' => false]);

    $this->actingAs($caregiver)
        ->delete(route('admin.children.destroy', $inactiveChild))
        ->assertForbidden();

    $this->actingAs($caregiver)
        ->delete(route('admin.caregivers.destroy', $otherCaregiver))
        ->assertForbidden();

    $this->assertDatabaseHas('children', ['id' => $inactiveChild->id]);
    $this->assertDatabaseHas('users', ['id' => $otherCaregiver->id]);
});
