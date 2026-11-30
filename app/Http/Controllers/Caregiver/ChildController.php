<?php

namespace App\Http\Controllers\Caregiver;

use App\Enums\CareSessionStatus;
use App\Enums\DailyLogType;
use App\Enums\NoteRecipient;
use App\Enums\NoteSenderType;
use App\Events\DailyLogCreated;
use App\Events\SessionNoteCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Caregiver\StoreDailyLogRequest;
use App\Http\Requests\StoreSessionNoteRequest;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\DailyLog;
use App\Models\SessionNote;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ChildController extends Controller
{
    public function index(Request $request): View
    {
        $caregiver = $request->user();

        $children = Child::query()
            ->active()
            ->where('caregiver_id', $caregiver->id)
            ->with(['activeSession', 'latestSession'])
            ->withCount([
                'sessionNotes as unread_caregiver_notes_count' => function ($q): void {
                    $q->where('session_notes.recipient', NoteRecipient::Caregiver)
                        ->where('session_notes.sender_type', NoteSenderType::Parent)
                        ->whereNull('session_notes.read_at');
                },
            ])
            ->orderByDesc(
                CareSession::query()
                    ->selectRaw('1')
                    ->whereColumn('care_sessions.child_id', 'children.id')
                    ->where('status', CareSessionStatus::Active)
                    ->limit(1),
            )
            ->orderBy('name')
            ->get();

        return view('caregiver.children.index', [
            'children' => $children,
        ]);
    }

    public function show(Request $request, Child $child): View
    {
        Gate::authorize('view', $child);

        $date = (string) $request->string('date', now()->toDateString());

        $child->load(['activeSession', 'guardians']);

        $sessionsForDate = $child->careSessions()
            ->whereDate('checked_in_at', $date)
            ->with(['dailyLogs.user'])
            ->latest('checked_in_at')
            ->get();

        $logs = $sessionsForDate->flatMap->dailyLogs->sortByDesc('logged_at')->values();

        $sessionIds = $child->careSessions()->pluck('id');

        SessionNote::query()
            ->whereIn('care_session_id', $sessionIds)
            ->where('recipient', NoteRecipient::Caregiver)
            ->where('sender_type', NoteSenderType::Parent)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $notes = SessionNote::query()
            ->with('senderUser')
            ->whereIn('care_session_id', $sessionIds)
            ->where('recipient', NoteRecipient::Caregiver)
            ->orderBy('created_at')
            ->get();

        return view('caregiver.children.show', [
            'child' => $child,
            'activeSession' => $child->activeSession,
            'date' => $date,
            'logs' => $logs,
            'notes' => $notes,
        ]);
    }

    public function storeLog(StoreDailyLogRequest $request, Child $child): RedirectResponse
    {
        Gate::authorize('log', $child);

        $activeSession = $child->activeSession()->first();

        if ($activeSession === null) {
            return back()->with('error', 'Input log hanya bisa dilakukan saat anak sedang hadir.');
        }

        $validated = $request->validated();
        $type = DailyLogType::from($validated['type']);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('daily-logs', 'public')
            : null;

        $loggedAt = filled($validated['logged_at'] ?? null)
            ? Carbon::createFromFormat('Y-m-d H:i', now()->toDateString().' '.$validated['logged_at'])
            : now();

        $details = $validated['details'] ?? [];
        if ($type === DailyLogType::Toilet) {
            $details['diaper_changed'] = $request->boolean('details.diaper_changed');
        }

        $log = DailyLog::query()->create([
            'care_session_id' => $activeSession->id,
            'user_id' => $request->user()->id,
            'type' => $type,
            'details' => $details !== [] ? $details : null,
            'note' => $validated['note'] ?? null,
            'photo_path' => $photoPath,
            'logged_at' => $loggedAt,
        ]);

        RealtimeBroadcaster::dispatch(new DailyLogCreated(
            logId: $log->id,
            sessionId: $activeSession->id,
            childId: $child->id,
            caregiverId: $activeSession->caregiver_id,
            tokenHash: $activeSession->access_token_hash,
            type: $type->value,
        ));

        return back()->with('success', "Log {$type->label()} untuk {$child->displayName()} berhasil disimpan!");
    }

    public function storeNote(StoreSessionNoteRequest $request, Child $child): RedirectResponse
    {
        Gate::authorize('log', $child);

        $session = $child->activeSession()->first() ?? $child->latestSession()->first();

        if ($session === null) {
            return back()->with('error', 'Belum ada sesi penitipan untuk anak ini.');
        }

        $note = SessionNote::query()->create([
            'care_session_id' => $session->id,
            'parent_id' => $request->validated('parent_id'),
            'sender_type' => NoteSenderType::Caregiver,
            'sender_user_id' => $request->user()->id,
            'recipient' => NoteRecipient::Caregiver,
            'body' => $request->validated('body'),
            'read_at' => now(),
        ]);

        RealtimeBroadcaster::dispatch(new SessionNoteCreated(
            noteId: $note->id,
            sessionId: $session->id,
            childId: $child->id,
            caregiverId: $session->caregiver_id,
            tokenHash: $session->access_token_hash,
            recipient: NoteRecipient::Caregiver->value,
            senderType: NoteSenderType::Caregiver->value,
        ));

        return back()->with('success', 'Balasan catatan berhasil dikirim ke orang tua.');
    }
}
