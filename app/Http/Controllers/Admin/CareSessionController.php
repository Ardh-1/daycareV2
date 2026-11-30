<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifyPickupRequest;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\Setting;
use App\Services\BillingCalculator;
use App\Services\CareSessionManager;
use App\Services\PickupVerifier;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CareSessionController extends Controller
{
    public function __construct(
        private CareSessionManager $sessionManager,
        private PickupVerifier $pickupVerifier,
        private BillingCalculator $billingCalculator,
    ) {}

    public function checkIn(Request $request, Child $child): RedirectResponse
    {
        try {
            $session = $this->sessionManager->checkIn($child, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('admin.sessions.link', $session)
            ->with('success', "{$child->displayName()} berhasil check-in! Bagikan link sesi kepada orang tua.");
    }

    public function showLink(CareSession $session): View
    {
        $session->load(['child.guardians', 'caregiver']);

        return view('admin.sessions.link', [
            'session' => $session,
            'parentUrl' => $session->parentAccessUrl(),
            'daycareName' => Setting::getValue('daycare_name'),
        ]);
    }

    public function regenerateCode(CareSession $session): RedirectResponse
    {
        try {
            $this->sessionManager->regeneratePickupCode($session);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Kode penjemputan 5 digit baru telah dibuat dan tampil di halaman orang tua.');
    }

    public function showPickup(CareSession $session): View|RedirectResponse
    {
        $session->load(['child.guardians', 'child.authorizedPickups', 'caregiver', 'invoice']);

        if (! $session->isActive()) {
            if ($session->invoice !== null) {
                return redirect()->route('admin.invoices.show', $session->invoice);
            }

            return redirect()->route('admin.children.index')
                ->with('error', 'Sesi penitipan ini sudah tidak aktif.');
        }

        $config = Setting::billingConfig();
        $preview = $this->billingCalculator->calculate(
            checkedInAt: $session->checked_in_at,
            checkedOutAt: now(),
            dailyRate: $config['daily_rate'],
            normalHours: $config['normal_hours'],
            overtimeHourlyRate: $config['overtime_hourly_rate'],
        );

        return view('admin.sessions.pickup', [
            'session' => $session,
            'candidates' => $session->child->pickupCandidates(),
            'preview' => $preview,
        ]);
    }

    public function verifyPickup(VerifyPickupRequest $request, CareSession $session): RedirectResponse
    {
        $result = $this->pickupVerifier->verifyAndCheckOut(
            session: $session,
            code: $request->validated('pickup_code'),
            pickedUpByName: $request->validated('picked_up_by_name'),
            admin: $request->user(),
        );

        if (! $result['success']) {
            return back()
                ->withInput($request->only('picked_up_by_name'))
                ->withErrors(['pickup_code' => $result['message']]);
        }

        return redirect()
            ->route('admin.invoices.show', $result['invoice'])
            ->with('success', $result['message']);
    }
}
