<?php

use App\Models\User;

it('redirects admin to admin children grid after login', function (): void {
    $admin = User::factory()->admin()->create(['email' => 'admin@example.com']);

    $this->post(route('login.submit'), [
        'email' => 'admin@example.com',
        'password' => 'password',
    ])->assertRedirect(route('admin.children.index'));

    $this->assertAuthenticatedAs($admin);
});

it('redirects caregiver to caregiver children grid after login', function (): void {
    $caregiver = User::factory()->caregiver()->create(['email' => 'cg@example.com']);

    $this->post(route('login.submit'), [
        'email' => 'cg@example.com',
        'password' => 'password',
    ])->assertRedirect(route('caregiver.children.index'));

    $this->assertAuthenticatedAs($caregiver);
});

it('prevents inactive users from logging in', function (): void {
    User::factory()->caregiver()->inactive()->create(['email' => 'off@example.com']);

    $this->post(route('login.submit'), [
        'email' => 'off@example.com',
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('enforces role boundaries between admin and caregiver', function (): void {
    $admin = User::factory()->admin()->create();
    $caregiver = User::factory()->caregiver()->create();

    $this->actingAs($caregiver)->get(route('admin.children.index'))->assertForbidden();
    $this->actingAs($admin)->get(route('caregiver.children.index'))->assertForbidden();
});
