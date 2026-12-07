<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CareSessionStatus;
use App\Enums\InvoiceStatus;
use App\Enums\NoteRecipient;
use App\Enums\NoteSenderType;
use App\Events\ChildUpdated;
use App\Events\SessionNoteCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreChildRequest;
use App\Http\Requests\StoreSessionNoteRequest;
use App\Models\CareSession;
use App\Models\Child;
use App\Models\Invoice;
use App\Models\SessionNote;
use App\Models\User;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ChildController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $statusFilter = (string) $request->string('status', 'all');

        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $summary = [
            'present_today' => CareSession::query()
                ->whereBetween('checked_in_at', [$todayStart, $todayEnd])
                ->whereIn('status', [CareSessionStatus::Active, CareSessionStatus::Completed])
                ->count(),
            'not_picked_up' => CareSession::query()
                ->where('status', CareSessionStatus::Active)
                ->count(),
            'unpaid_invoices' => Invoice::query()
                ->where('status', InvoiceStatus::Unpaid)
                ->count(),
        ];

        $query = Child::query()
            ->with([
                'caregiver',
                'guardians',
                'activeSession',
                'latestSession.invoice',
            ])
            ->withCount([
                'sessionNotes as unread_admin_notes_count' => function ($q): void {
                    $q->where('session_notes.recipient', NoteRecipient::Admin)
                        ->where('session_notes.sender_type', NoteSenderType::Parent)
                        ->whereNull('session_notes.read_at');
                },
            ]);

        if ($statusFilter === 'inactive') {
            $query->where('is_active', false);
        } else {
            $query->where('is_active', true);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nickname', 'like', "%{$search}%");
            });
        }

        if ($statusFilter === 'active') {
            $query->whereHas('activeSession');
        } elseif ($statusFilter === 'not_here') {
            $query->whereDoesntHave('activeSession')
                ->whereDoesntHave('careSessions', function ($q) use ($todayStart, $todayEnd): void {
                    $q->whereBetween('checked_in_at', [$todayStart, $todayEnd])
                        ->where('status', CareSessionStatus::Completed);
                });
        } elseif ($statusFilter === 'completed') {
            $query->whereDoesntHave('activeSession')
                ->whereHas('careSessions', function ($q) use ($todayStart, $todayEnd): void {
                    $q->whereBetween('checked_in_at', [$todayStart, $todayEnd])
                        ->where('status', CareSessionStatus::Completed);
                });
        }

        $children = $query
            ->orderByDesc(
                CareSession::query()
                    ->selectRaw('1')
                    ->whereColumn('care_sessions.child_id', 'children.id')
                    ->where('status', CareSessionStatus::Active)
                    ->limit(1),
            )
            ->orderBy('name')
            ->get();

        return view('admin.children.index', [
            'children' => $children,
            'summary' => $summary,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function create(): View
    {
        return view('admin.children.create', [
            'caregivers' => User::query()->caregivers()->active()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreChildRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('children', 'public')
            : null;

        $child = DB::transaction(function () use ($validated, $photoPath): Child {
            $child = Child::query()->create([
                'name' => $validated['name'],
                'nickname' => $validated['nickname'] ?? null,
                'birth_date' => $validated['birth_date'],
                'gender' => $validated['gender'],
                'photo_path' => $photoPath,
                'allergies' => $validated['allergies'] ?? null,
                'medical_notes' => $validated['medical_notes'] ?? null,
                'caregiver_id' => $validated['caregiver_id'] ?? null,
                'is_active' => true,
            ]);

            foreach ($validated['guardians'] as $guardianData) {
                $child->guardians()->create($guardianData);
            }

            foreach ($validated['authorized_pickups'] ?? [] as $pickupData) {
                if (filled($pickupData['name'] ?? null)) {
                    $child->authorizedPickups()->create($pickupData);
                }
            }

            return $child;
        });

        RealtimeBroadcaster::dispatch(new ChildUpdated($child->id, 'created', [$child->caregiver_id]));

        return redirect()
            ->route('admin.children.index')
            ->with('success', "Data {$child->displayName()} berhasil ditambahkan.");
    }

    public function show(Child $child): View
    {
        $child->load(['caregiver', 'guardians', 'authorizedPickups', 'activeSession', 'latestSession.invoice']);

        return view('admin.children.show', [
            'child' => $child,
        ]);
    }

    public function edit(Child $child): View
    {
        $child->load(['guardians', 'authorizedPickups']);

        return view('admin.children.edit', [
            'child' => $child,
            'caregivers' => User::query()->caregivers()->active()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreChildRequest $request, Child $child): RedirectResponse
    {
        $validated = $request->validated();

        $photoPath = $child->photo_path;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('children', 'public');
        }

        $oldCaregiverId = $child->caregiver_id;

        DB::transaction(function () use ($child, $validated, $photoPath): void {
            $child->update([
                'name' => $validated['name'],
                'nickname' => $validated['nickname'] ?? null,
                'birth_date' => $validated['birth_date'],
                'gender' => $validated['gender'],
                'photo_path' => $photoPath,
                'allergies' => $validated['allergies'] ?? null,
                'medical_notes' => $validated['medical_notes'] ?? null,
                'caregiver_id' => $validated['caregiver_id'] ?? null,
            ]);

            $child->guardians()->delete();
            foreach ($validated['guardians'] as $guardianData) {
                $child->guardians()->create($guardianData);
            }

            $child->authorizedPickups()->delete();
            foreach ($validated['authorized_pickups'] ?? [] as $pickupData) {
                if (filled($pickupData['name'] ?? null)) {
                    $child->authorizedPickups()->create($pickupData);
                }
            }
        });

        RealtimeBroadcaster::dispatch(new ChildUpdated($child->id, 'updated', [$oldCaregiverId, $child->caregiver_id]));

        return redirect()
            ->route('admin.children.show', $child)
            ->with('success', "Profil {$child->displayName()} berhasil diperbarui.");
    }

    public function toggleActive(Child $child): RedirectResponse
    {
        if ($child->is_active && $child->activeSession()->exists()) {
            return back()->with('error', 'Tidak dapat menonaktifkan anak yang sedang berada dalam sesi aktif.');
        }

        $child->update(['is_active' => ! $child->is_active]);

        RealtimeBroadcaster::dispatch(new ChildUpdated($child->id, 'toggled', [$child->caregiver_id]));

        $statusText = $child->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';

        return back()->with('success', "{$child->displayName()} berhasil {$statusText}.");
    }

    public function destroy(Child $child): RedirectResponse
    {
        if ($child->is_active) {
            return back()->with('error', 'Hanya anak dengan status nonaktif yang dapat dihapus.');
        }

        if ($child->activeSession()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus anak yang sedang berada dalam sesi aktif.');
        }

        $childId = $child->id;
        $caregiverId = $child->caregiver_id;
        $displayName = $child->displayName();

        $photoPaths = $child->dailyLogs()
            ->whereNotNull('daily_logs.photo_path')
            ->pluck('daily_logs.photo_path')
            ->all();

        if ($child->photo_path !== null) {
            $photoPaths[] = $child->photo_path;
        }

        DB::transaction(function () use ($child): void {
            $child->delete();
        });

        if ($photoPaths !== []) {
            Storage::disk('public')->delete($photoPaths);
        }

        RealtimeBroadcaster::dispatch(new ChildUpdated($childId, 'deleted', [$caregiverId]));

        return redirect()
            ->route('admin.children.index', ['status' => 'inactive'])
            ->with('success', "Data {$displayName} berhasil dihapus permanen.");
    }

    public function logs(Request $request, Child $child): View
    {
        $date = (string) $request->string('date', now()->toDateString());

        $sessions = $child->careSessions()
            ->whereDate('checked_in_at', $date)
            ->with(['caregiver', 'dailyLogs.user'])
            ->latest('checked_in_at')
            ->get();

        $logs = $sessions->flatMap->dailyLogs->sortByDesc('logged_at')->values();

        return view('admin.children.logs', [
            'child' => $child->load('caregiver'),
            'date' => $date,
            'sessions' => $sessions,
            'logs' => $logs,
        ]);
    }

    public function invoices(Child $child): View
    {
        $invoices = Invoice::query()
            ->with(['careSession', 'confirmedByUser'])
            ->whereHas('careSession', fn ($q) => $q->where('child_id', $child->id))
            ->latest()
            ->get();

        return view('admin.children.invoices', [
            'child' => $child,
            'invoices' => $invoices,
        ]);
    }

    public function notes(Child $child): View
    {
        $sessionIds = $child->careSessions()->pluck('id');

        SessionNote::query()
            ->whereIn('care_session_id', $sessionIds)
            ->where('recipient', NoteRecipient::Admin)
            ->where('sender_type', NoteSenderType::Parent)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $notes = SessionNote::query()
            ->with(['senderUser', 'careSession'])
            ->whereIn('care_session_id', $sessionIds)
            ->where('recipient', NoteRecipient::Admin)
            ->orderBy('created_at')
            ->get();

        $latestSession = $child->latestSession()->first();

        return view('admin.children.notes', [
            'child' => $child,
            'notes' => $notes,
            'latestSession' => $latestSession,
        ]);
    }

    public function storeNote(StoreSessionNoteRequest $request, Child $child): RedirectResponse
    {
        $session = $child->activeSession()->first() ?? $child->latestSession()->first();

        if ($session === null) {
            return back()->with('error', 'Belum ada sesi penitipan untuk anak ini.');
        }

        $note = SessionNote::query()->create([
            'care_session_id' => $session->id,
            'parent_id' => $request->validated('parent_id'),
            'sender_type' => NoteSenderType::Admin,
            'sender_user_id' => $request->user()->id,
            'recipient' => NoteRecipient::Admin,
            'body' => $request->validated('body'),
            'read_at' => now(),
        ]);

        RealtimeBroadcaster::dispatch(new SessionNoteCreated(
            noteId: $note->id,
            sessionId: $session->id,
            childId: $child->id,
            caregiverId: $session->caregiver_id,
            tokenHash: $session->access_token_hash,
            recipient: NoteRecipient::Admin->value,
            senderType: NoteSenderType::Admin->value,
        ));

        return back()->with('success', 'Balasan catatan berhasil dikirim.');
    }
}
