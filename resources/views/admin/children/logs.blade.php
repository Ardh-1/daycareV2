<x-layouts.admin title="Log Harian · {{ $child->displayName() }}">
    <div class="max-w-3xl mx-auto space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <x-child-avatar :child="$child" size="sm" />
                <div>
                    <h1 class="text-xl font-extrabold text-[#3B3540]">Log Harian {{ $child->displayName() }}</h1>
                    <p class="text-xs text-gray-500">Caregiver: {{ $child->caregiver?->name ?? '-' }}</p>
                </div>
            </div>
            <a href="{{ route('admin.children.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali</a>
        </div>

        <form method="GET" action="{{ route('admin.children.logs', $child) }}" class="rounded-2xl bg-white border border-sky-100 p-4 flex items-center gap-3 shadow-xs">
            <label class="text-sm font-bold text-gray-700">Tanggal:</label>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                   class="rounded-xl border border-sky-200 px-3 py-2 text-sm font-semibold">
        </form>

        <div data-realtime-sync="admin-child-logs">
        @if ($logs->isEmpty())
            <div class="rounded-3xl bg-white border border-peach-100 p-10 text-center">
                <div class="text-4xl mb-2">📋</div>
                <p class="font-bold text-gray-700">Belum ada log harian pada tanggal ini.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($logs as $log)
                    <div class="rounded-3xl bg-white border border-peach-100 p-4 shadow-xs flex gap-4">
                        <div class="w-11 h-11 rounded-2xl border flex items-center justify-center text-xl shrink-0 {{ $log->type->badgeClasses() }}">
                            {{ $log->type->emoji() }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-extrabold text-sm text-[#3B3540]">{{ $log->type->label() }}</span>
                                <span class="text-xs font-bold text-gray-500">{{ $log->logged_at->format('H:i') }} · {{ $log->user?->name ?? '-' }}</span>
                            </div>
                            @if ($log->summaryText() !== '')
                                <p class="text-sm font-semibold text-gray-700 mt-1">{{ $log->summaryText() }}</p>
                            @endif
                            @if ($log->note)
                                <p class="text-sm text-gray-600 mt-1">{{ $log->note }}</p>
                            @endif
                            @if ($log->photoUrl())
                                <img src="{{ $log->photoUrl() }}" alt="Foto log" class="mt-3 rounded-2xl max-h-64 object-cover border border-peach-100">
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        </div>
    </div>
</x-layouts.admin>

