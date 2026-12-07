<x-layouts.admin title="Daftar Anak">
    {{-- Ringkasan Hari Ini --}}
    <div data-realtime-sync="admin-summary" class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="rounded-3xl bg-mint-50 border border-mint-200 p-4 flex items-center gap-4 shadow-xs">
            <div class="w-12 h-12 rounded-2xl bg-mint-200/70 flex items-center justify-center text-2xl">🌞</div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wide text-mint-700">Hadir Hari Ini</div>
                <div class="text-2xl font-extrabold text-mint-800">{{ $summary['present_today'] }}</div>
            </div>
        </div>

        <div class="rounded-3xl bg-peach-50 border border-peach-200 p-4 flex items-center gap-4 shadow-xs">
            <div class="w-12 h-12 rounded-2xl bg-peach-200/70 flex items-center justify-center text-2xl">🧸</div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wide text-peach-700">Belum Dijemput</div>
                <div class="text-2xl font-extrabold text-peach-800">{{ $summary['not_picked_up'] }}</div>
            </div>
        </div>

        <a href="{{ route('admin.invoices.index', ['status' => 'unpaid']) }}"
           class="rounded-3xl bg-butter-50 border border-butter-200 p-4 flex items-center gap-4 shadow-xs hover:border-butter-400 transition">
            <div class="w-12 h-12 rounded-2xl bg-butter-200/70 flex items-center justify-center text-2xl">🧾</div>
            <div>
                <div class="text-xs font-bold uppercase tracking-wide text-butter-700">Tagihan Belum Lunas</div>
                <div class="text-2xl font-extrabold text-butter-800">{{ $summary['unpaid_invoices'] }}</div>
            </div>
        </a>
    </div>

    {{-- Toolbar: Pencarian, Filter, + Tambah Anak --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <form method="GET" action="{{ route('admin.children.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama anak..."
                       class="w-full rounded-2xl border border-peach-200 bg-white pl-10 pr-4 py-2.5 text-sm focus:border-peach-400 focus:outline-none focus:ring-2 focus:ring-peach-100">
                <span class="absolute left-3.5 top-2.5 text-gray-400">🔍</span>
            </div>

            <select name="status" onchange="this.form.submit()"
                    class="rounded-2xl border border-peach-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 focus:border-peach-400 focus:outline-none">
                <option value="all" @selected($statusFilter === 'all')>Semua Aktif</option>
                <option value="active" @selected($statusFilter === 'active')>Sedang Hadir</option>
                <option value="not_here" @selected($statusFilter === 'not_here')>Belum Hadir</option>
                <option value="completed" @selected($statusFilter === 'completed')>Sudah Dijemput Hari Ini</option>
                <option value="inactive" @selected($statusFilter === 'inactive')>Nonaktif</option>
            </select>

            @if ($search !== '' || $statusFilter !== 'all')
                <a href="{{ route('admin.children.index') }}" class="text-xs font-bold text-peach-600 hover:underline px-2">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.children.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-peach-400 hover:bg-peach-500 text-white font-extrabold text-sm shadow-sm transition shrink-0">
            <span>＋</span>
            <span>Tambah Anak</span>
        </a>
    </div>

    {{-- Grid Daftar Anak 3x* --}}
    <div data-realtime-sync="admin-children-grid">
    @if ($children->isEmpty())
        <div class="rounded-3xl bg-white border border-peach-100 p-12 text-center shadow-xs">
            <div class="text-5xl mb-3">☁️</div>
            <h2 class="text-lg font-extrabold text-gray-800">Belum ada data anak</h2>
            <p class="text-sm text-gray-500 mt-1 mb-5">Tambahkan anak pertama untuk mulai mencatat penitipan harian.</p>
            <a href="{{ route('admin.children.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl bg-peach-400 hover:bg-peach-500 text-white font-bold text-sm">
                ＋ Tambah Anak
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($children as $child)
                @php
                    $activeSession = $child->activeSession;
                    $latestSession = $child->latestSession;
                    $isCompletedToday = $activeSession === null
                        && $latestSession !== null
                        && $latestSession->isCompleted()
                        && $latestSession->checked_in_at->isToday();
                    $linkSession = $activeSession ?? ($latestSession && $latestSession->isLinkValid() ? $latestSession : null);
                    $todayInvoice = $isCompletedToday ? $latestSession->invoice : null;
                @endphp

                <div class="rounded-3xl bg-white border border-peach-100 hover:border-peach-200 p-5 shadow-xs hover:shadow-md transition flex flex-col justify-between gap-4">
                    {{-- Header Kartu --}}
                    <div>
                        <div class="flex items-start gap-3.5">
                            <x-child-avatar :child="$child" size="md" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="font-extrabold text-base text-[#3B3540] truncate">{{ $child->displayName() }}</h3>
                                    <span class="text-xs font-bold text-gray-500 shrink-0">{{ $child->ageLabel() }}</span>
                                </div>
                                <p class="text-xs text-gray-500 truncate">{{ $child->name }}</p>
                                <p class="text-xs font-semibold text-lavender-700 mt-1">
                                    🧸 {{ $child->caregiver?->name ?? 'Belum ada caregiver' }}
                                </p>
                            </div>
                        </div>

                        {{-- Status & Alergi --}}
                        <div class="mt-3.5 flex flex-wrap items-center gap-2">
                            @if ($activeSession)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-mint-100 text-mint-800 border border-mint-200">
                                    <span class="w-2 h-2 rounded-full bg-mint-500"></span>
                                    Hadir {{ $activeSession->checked_in_at->format('H:i') }}
                                </span>
                            @elseif ($isCompletedToday)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 border border-sky-200">
                                    ✓ Dijemput {{ $latestSession->checked_out_at?->format('H:i') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-cream-100 text-gray-600 border border-cream-200">
                                    ○ Belum hadir
                                </span>
                            @endif

                            @if ($child->hasHealthAlerts())
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200" title="{{ $child->allergies }}">
                                    ⚠️ Alergi/Medis
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Aksi Utama --}}
                    <div class="space-y-3">
                        @if ($activeSession)
                            <a href="{{ route('admin.sessions.pickup', $activeSession) }}"
                               class="w-full py-2.5 rounded-2xl bg-sky-400 hover:bg-sky-500 text-white font-extrabold text-sm text-center block shadow-xs transition">
                                🚗 Jemput Anak
                            </a>
                        @elseif ($todayInvoice && ! $todayInvoice->isPaid())
                            <a href="{{ route('admin.invoices.show', $todayInvoice) }}"
                               class="w-full py-2.5 rounded-2xl bg-butter-400 hover:bg-butter-500 text-[#3B3540] font-extrabold text-sm text-center block shadow-xs transition">
                                💳 Tandai Lunas (Rp{{ number_format((float) $todayInvoice->total_amount, 0, ',', '.') }})
                            </a>
                        @elseif ($child->is_active)
                            <form method="POST" action="{{ route('admin.children.check-in', $child) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full py-2.5 rounded-2xl bg-mint-400 hover:bg-mint-500 text-white font-extrabold text-sm shadow-xs transition cursor-pointer">
                                    ✨ Check-in Hari Ini
                                </button>
                            </form>
                        @else
                            <div class="flex items-center gap-2">
                                <div class="flex-1 py-2.5 rounded-2xl bg-gray-100 text-gray-500 font-bold text-xs text-center">
                                    Anak Nonaktif
                                </div>
                                <form method="POST" action="{{ route('admin.children.destroy', $child) }}"
                                      onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus permanen data {$child->displayName()} beserta seluruh riwayat sesi & tagihannya? Tindakan ini tidak dapat dibatalkan.") }})">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3.5 py-2.5 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-extrabold text-xs shadow-xs transition cursor-pointer">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        @endif

                        {{-- 5 Ikon Per Anak --}}
                        <div class="grid grid-cols-5 gap-1.5 pt-2 border-t border-peach-50">
                            @if ($linkSession)
                                <a href="{{ route('admin.sessions.link', $linkSession) }}" title="Tampil ulang link & QR orang tua"
                                   class="flex flex-col items-center justify-center py-1.5 rounded-xl bg-lavender-50 hover:bg-lavender-100 text-lavender-800 transition">
                                    <span class="text-base">🔗</span>
                                    <span class="text-[10px] font-bold">Link</span>
                                </a>
                            @else
                                <span title="Belum ada link sesi aktif"
                                      class="flex flex-col items-center justify-center py-1.5 rounded-xl bg-gray-50 text-gray-300 cursor-not-allowed">
                                    <span class="text-base opacity-50">🔗</span>
                                    <span class="text-[10px] font-bold">Link</span>
                                </span>
                            @endif

                            <a href="{{ route('admin.children.invoices', $child) }}" title="Riwayat tagihan anak"
                               class="flex flex-col items-center justify-center py-1.5 rounded-xl bg-butter-50 hover:bg-butter-100 text-butter-800 transition">
                                <span class="text-base">🧾</span>
                                <span class="text-[10px] font-bold">Tagihan</span>
                            </a>

                            <a href="{{ route('admin.children.logs', $child) }}" title="Log harian anak"
                               class="flex flex-col items-center justify-center py-1.5 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-800 transition">
                                <span class="text-base">📋</span>
                                <span class="text-[10px] font-bold">Log</span>
                            </a>

                            <a href="{{ route('admin.children.notes', $child) }}" title="Catatan orang tua"
                               class="relative flex flex-col items-center justify-center py-1.5 rounded-xl bg-peach-50 hover:bg-peach-100 text-peach-800 transition">
                                <span class="text-base">💬</span>
                                <span class="text-[10px] font-bold">Catatan</span>
                                @if ($child->unread_admin_notes_count > 0)
                                    <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-500 text-white text-[10px] font-extrabold flex items-center justify-center">
                                        {{ $child->unread_admin_notes_count }}
                                    </span>
                                @endif
                            </a>

                            <a href="{{ route('admin.children.show', $child) }}" title="Profil & edit data anak"
                               class="flex flex-col items-center justify-center py-1.5 rounded-xl bg-mint-50 hover:bg-mint-100 text-mint-800 transition">
                                <span class="text-base">👤</span>
                                <span class="text-[10px] font-bold">Profil</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    </div>
</x-layouts.admin>

