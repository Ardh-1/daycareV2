<?php

namespace App\Services;

use App\Enums\CareSessionStatus;
use App\Enums\InvoiceStatus;
use App\Events\CareSessionUpdated;
use App\Models\CareSession;
use App\Models\Invoice;
use App\Models\Setting;
use App\Models\User;
use App\Support\RealtimeBroadcaster;
use Illuminate\Support\Facades\DB;

class PickupVerifier
{
    public function __construct(
        private BillingCalculator $billingCalculator,
    ) {}

    /**
     * @return array{success: bool, message: string, locked: bool, invoice: ?Invoice}
     */
    public function verifyAndCheckOut(
        CareSession $session,
        string $code,
        string $pickedUpByName,
        User $admin,
    ): array {
        if (! $session->isActive()) {
            return [
                'success' => false,
                'message' => 'Sesi penitipan ini sudah selesai atau tidak aktif.',
                'locked' => false,
                'invoice' => null,
            ];
        }

        if ($session->isLocked()) {
            return [
                'success' => false,
                'message' => 'Verifikasi terkunci karena 5 kali salah kode. Klik "Buat Ulang Kode" terlebih dahulu.',
                'locked' => true,
                'invoice' => null,
            ];
        }

        $expectedCode = (string) $session->pickup_code;

        if (! hash_equals($expectedCode, trim($code))) {
            $session->increment('pickup_code_attempts');
            $session->refresh();

            if ($session->isLocked()) {
                return [
                    'success' => false,
                    'message' => 'Kode salah 5 kali. Sesi terkunci — silakan buat ulang kode penjemputan.',
                    'locked' => true,
                    'invoice' => null,
                ];
            }

            $remaining = $session->remainingAttempts();

            return [
                'success' => false,
                'message' => "Kode penjemputan salah. Sisa percobaan: {$remaining} kali.",
                'locked' => false,
                'invoice' => null,
            ];
        }

        $invoice = DB::transaction(function () use ($session, $pickedUpByName, $admin): Invoice {
            $checkedOutAt = now();
            $config = Setting::billingConfig();

            $calculation = $this->billingCalculator->calculate(
                checkedInAt: $session->checked_in_at,
                checkedOutAt: $checkedOutAt,
                dailyRate: $config['daily_rate'],
                normalHours: $config['normal_hours'],
                overtimeHourlyRate: $config['overtime_hourly_rate'],
            );

            $session->update([
                'checked_out_at' => $checkedOutAt,
                'checked_out_by' => $admin->id,
                'picked_up_by_name' => $pickedUpByName,
                'access_expires_at' => $checkedOutAt->copy()->addHours(24),
                'status' => CareSessionStatus::Completed,
            ]);

            return Invoice::query()->create([
                'care_session_id' => $session->id,
                'duration_minutes' => $calculation['duration_minutes'],
                'daily_rate' => $calculation['daily_rate'],
                'normal_hours' => $calculation['normal_hours'],
                'overtime_hourly_rate' => $calculation['overtime_hourly_rate'],
                'overtime_hours' => $calculation['overtime_hours'],
                'overtime_amount' => $calculation['overtime_amount'],
                'total_amount' => $calculation['total_amount'],
                'status' => InvoiceStatus::Unpaid,
            ]);
        });

        RealtimeBroadcaster::dispatch(new CareSessionUpdated(
            sessionId: $session->id,
            childId: $session->child_id,
            caregiverId: $session->caregiver_id,
            tokenHash: $session->access_token_hash,
            action: 'checked_out',
        ));

        return [
            'success' => true,
            'message' => 'Penjemputan berhasil diverifikasi dan tagihan telah dibuat.',
            'locked' => false,
            'invoice' => $invoice,
        ];
    }
}
