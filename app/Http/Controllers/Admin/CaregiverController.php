<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Events\ChildUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCaregiverRequest;
use App\Http\Requests\Admin\UpdateCaregiverRequest;
use App\Models\Child;
use App\Models\User;
use App\Support\RealtimeBroadcaster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CaregiverController extends Controller
{
    public function index(): View
    {
        $caregivers = User::query()
            ->caregivers()
            ->with(['assignedChildren' => fn ($q) => $q->where('is_active', true)->orderBy('name')])
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        $allChildren = Child::query()->active()->orderBy('name')->get();

        return view('admin.caregivers.index', [
            'caregivers' => $caregivers,
            'allChildren' => $allChildren,
        ]);
    }

    public function create(): View
    {
        return view('admin.caregivers.create');
    }

    public function store(StoreCaregiverRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => UserRole::Caregiver,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.caregivers.index')
            ->with('success', "Akun caregiver {$validated['name']} berhasil dibuat.");
    }

    public function edit(User $caregiver): View
    {
        abort_unless($caregiver->isCaregiver(), 404);

        return view('admin.caregivers.edit', [
            'caregiver' => $caregiver,
        ]);
    }

    public function update(UpdateCaregiverRequest $request, User $caregiver): RedirectResponse
    {
        abort_unless($caregiver->isCaregiver(), 404);

        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ];

        if (filled($validated['password'] ?? null)) {
            $data['password'] = Hash::make($validated['password']);
        }

        $caregiver->update($data);

        return redirect()
            ->route('admin.caregivers.index')
            ->with('success', "Data caregiver {$caregiver->name} berhasil diperbarui.");
    }

    public function toggleActive(User $caregiver): RedirectResponse
    {
        abort_unless($caregiver->isCaregiver(), 404);

        $caregiver->update(['is_active' => ! $caregiver->is_active]);

        $statusText = $caregiver->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$caregiver->name} berhasil {$statusText}.");
    }

    public function destroy(User $caregiver): RedirectResponse
    {
        abort_unless($caregiver->isCaregiver(), 404);

        $caregiverId = $caregiver->id;
        $caregiverName = $caregiver->name;

        DB::transaction(function () use ($caregiver, $caregiverId): void {
            DB::table('sessions')->where('user_id', $caregiverId)->delete();
            $caregiver->delete();
        });

        RealtimeBroadcaster::dispatch(new ChildUpdated(0, 'reassigned', [$caregiverId]));

        return redirect()
            ->route('admin.caregivers.index')
            ->with('success', "Akun caregiver {$caregiverName} berhasil dihapus.");
    }

    public function assignChildren(Request $request, User $caregiver): RedirectResponse
    {
        abort_unless($caregiver->isCaregiver(), 404);

        $validated = $request->validate([
            'child_ids' => ['nullable', 'array'],
            'child_ids.*' => ['integer', 'exists:children,id'],
        ]);

        $selectedIds = $validated['child_ids'] ?? [];

        Child::query()
            ->where('caregiver_id', $caregiver->id)
            ->whereNotIn('id', $selectedIds)
            ->update(['caregiver_id' => null]);

        if ($selectedIds !== []) {
            Child::query()
                ->whereIn('id', $selectedIds)
                ->update(['caregiver_id' => $caregiver->id]);
        }

        RealtimeBroadcaster::dispatch(new ChildUpdated(0, 'reassigned', [$caregiver->id]));

        return back()->with('success', "Penugasan anak untuk {$caregiver->name} berhasil diperbarui.");
    }
}
