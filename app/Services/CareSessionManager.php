<?php

namespace App\Services;

use App\Enums\CareSessionStatus;
use App\Events\CareSessionUpdated;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\User;
use App\Support\RealtimeBroadcaster;
use DomainException;
use Illuminate\Support\Str;

class CareSessionManager
{
    public function checkIn(Child $child, User $admin): CareSession
    {
        if ($child->activeSession()->exists()) {
            throw new DomainException('Anak ini masih memiliki sesi penitipan yang aktif.');
        }

        $plainToken = Str::random(64);
        $pickupCode = str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT);

        $session = CareSession::query()->create([
            'child_id' => $child->id,
            'caregiver_id' => $child->caregiver_id,
            'checked_in_at' => now(),
            'checked_in_by' => $admin->id,
            'pickup_code' => $pickupCode,
            'pickup_code_attempts' => 0,
            'access_token_hash' => hash('sha256', $plainToken),
            'access_token_encrypted' => $plainToken,
            'access_expires_at' => null,
            'status' => CareSessionStatus::Active,
        ]);

        RealtimeBroadcaster::dispatch(new CareSessionUpdated(
            sessionId: $session->id,
            childId: $session->child_id,
            caregiverId: $session->caregiver_id,
            tokenHash: $session->access_token_hash,
            action: 'checked_in',
        ));

        return $session;
    }

    public function regeneratePickupCode(CareSession $session): CareSession
    {
        if (! $session->isActive()) {
            throw new DomainException('Kode hanya dapat dibuat ulang untuk sesi yang sedang aktif.');
        }

        $session->update([
            'pickup_code' => str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT),
            'pickup_code_attempts' => 0,
        ]);

        $fresh = $session->fresh();

        RealtimeBroadcaster::dispatch(new CareSessionUpdated(
            sessionId: $fresh->id,
            childId: $fresh->child_id,
            caregiverId: $fresh->caregiver_id,
            tokenHash: $fresh->access_token_hash,
            action: 'code_regenerated',
        ));

        return $fresh;
    }
}
