<?php

namespace App\Http\Controllers\Parent;

use App\Enums\NoteRecipient;
use App\Enums\NoteSenderType;
use App\Events\SessionNoteCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSessionNoteRequest;
use App\Models\CareSession;
use App\Models\SessionNote;
use App\Models\Setting;
use App\Services\BillingCalculator;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function __construct(
        private BillingCalculator $billingCalculator,
    ) {}

    public function show(Request $request, string $token): View
    {
        /** @var CareSession $session */
        $session = $request->attributes->get('care_session');

        $session->load([
            'child.guardians',
            'caregiver',
            'dailyLogs.user',
            'notes.senderUser',
            'invoice',
        ]);

        $estimatedBilling = null;
        if ($session->isActive()) {
            $config = Setting::billingConfig();
            $estimatedBilling = $this->billingCalculator->calculate(
                checkedInAt: $session->checked_in_at,
                checkedOutAt: now(),
                dailyRate: $config['daily_rate'],
                normalHours: $config['normal_hours'],
                overtimeHourlyRate: $config['overtime_hourly_rate'],
            );
        }

        $activeTab = (string) $request->string('tab', 'beranda');
        if (! in_array($activeTab, ['beranda', 'catatan', 'tagihan'], true)) {
            $activeTab = 'beranda';
        }

        return view('parent.session', [
            'session' => $session,
            'token' => $token,
            'activeTab' => $activeTab,
            'estimatedBilling' => $estimatedBilling,
            'daycareName' => Setting::getValue('daycare_name'),
        ]);
    }

    public function storeNote(StoreSessionNoteRequest $request, string $token): RedirectResponse
    {
        /** @var CareSession $session */
        $session = $request->attributes->get('care_session');

        $recipient = NoteRecipient::from($request->validated('recipient', NoteRecipient::Caregiver->value));

        $note = SessionNote::query()->create([
            'care_session_id' => $session->id,
            'parent_id' => $request->validated('parent_id'),
            'sender_type' => NoteSenderType::Parent,
            'sender_user_id' => null,
            'recipient' => $recipient,
            'body' => $request->validated('body'),
            'read_at' => null,
        ]);

        RealtimeBroadcaster::dispatch(new SessionNoteCreated(
            noteId: $note->id,
            sessionId: $session->id,
            childId: $session->child_id,
            caregiverId: $session->caregiver_id,
            tokenHash: $session->access_token_hash,
            recipient: $recipient->value,
            senderType: NoteSenderType::Parent->value,
        ));

        return redirect()
            ->route('parent.session.show', ['token' => $token, 'tab' => 'catatan'])
            ->with('success', "Catatan berhasil dikirim ke {$recipient->label()}.");
    }
}
