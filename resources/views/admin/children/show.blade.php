<x-layouts.admin title="Profil {{ $child->displayName() }}">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.children.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali ke Daftar Anak</a>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.children.edit', $child) }}" class="px-4 py-2 rounded-2xl bg-peach-100 hover:bg-peach-200 text-peach-800 text-sm font-bold">
                    ✏️ Edit Profil
                </a>
                <form method="POST" action="{{ route('admin.children.toggle-active', $child) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 rounded-2xl {{ $child->is_active ? 'bg-rose-50 hover:bg-rose-100 text-rose-700' : 'bg-mint-100 hover:bg-mint-200 text-mint-800' }} text-sm font-bold cursor-pointer">
                        {{ $child->is_active ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                    </button>
                </form>
                @if (! $child->is_active)
                    <form method="POST" action="{{ route('admin.children.destroy', $child) }}"
                          onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus permanen data {$child->displayName()} beserta seluruh riwayat sesi & tagihannya? Tindakan ini tidak dapat dibatalkan.") }})">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white text-sm font-bold transition cursor-pointer">
                            🗑️ Hapus Permanen
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Kartu Profil --}}
        <div class="rounded-3xl bg-white border border-peach-100 p-6 shadow-xs flex flex-col sm:flex-row items-start gap-5">
            <x-child-avatar :child="$child" size="xl" />
            <div class="flex-1 space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-extrabold text-[#3B3540]">{{ $child->name }}</h1>
                    @if ($child->nickname)
                        <span class="px-3 py-0.5 rounded-full bg-peach-100 text-peach-800 text-xs font-bold">{{ $child->nickname }}</span>
                    @endif
                    @if (! $child->is_active)
                        <span class="px-3 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-bold">Nonaktif</span>
                    @endif
                </div>
                <p class="text-sm text-gray-600">
                    {{ $child->gender->label() }} · Lahir {{ $child->birth_date->translatedFormat('d F Y') }} ({{ $child->ageLabel() }})
                </p>
                <p class="text-sm font-bold text-lavender-700">
                    🧸 Caregiver: {{ $child->caregiver?->name ?? 'Belum ditugaskan' }}
                </p>
            </div>
        </div>

        {{-- Alergi & Kesehatan --}}
        <div class="rounded-3xl bg-rose-50/70 border border-rose-200 p-5">
            <h2 class="text-sm font-extrabold text-rose-800 mb-2">🩺 Alergi & Catatan Kesehatan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-xs font-bold text-rose-700">Alergi</div>
                    <p class="mt-0.5 text-gray-800">{{ $child->allergies ?: 'Tidak ada catatan alergi.' }}</p>
                </div>
                <div>
                    <div class="text-xs font-bold text-rose-700">Catatan Medis</div>
                    <p class="mt-0.5 text-gray-800">{{ $child->medical_notes ?: 'Tidak ada catatan medis khusus.' }}</p>
                </div>
            </div>
        </div>

        {{-- Orang Tua & Penjemput --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="rounded-3xl bg-white border border-mint-200 p-5 shadow-xs">
                <h2 class="text-sm font-extrabold text-mint-800 mb-3">👨‍👩‍👧 Orang Tua / Wali</h2>
                <div class="space-y-3">
                    @foreach ($child->guardians as $g)
                        <div class="rounded-2xl bg-mint-50/70 p-3 text-sm">
                            <div class="font-bold text-gray-800">{{ $g->name }} <span class="text-xs text-mint-700">({{ $g->relationship->label() }})</span></div>
                            <div class="text-xs text-gray-600 mt-0.5">📞 {{ $g->phone }} @if($g->email) · ✉️ {{ $g->email }} @endif</div>
                            @if ($g->address)
                                <div class="text-xs text-gray-500 mt-0.5">📍 {{ $g->address }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl bg-white border border-sky-200 p-5 shadow-xs">
                <h2 class="text-sm font-extrabold text-sky-800 mb-3">🚗 Penjemput Diizinkan</h2>
                @if ($child->authorizedPickups->isEmpty())
                    <p class="text-sm text-gray-500">Hanya orang tua/wali yang terdaftar.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($child->authorizedPickups as $p)
                            <div class="rounded-2xl bg-sky-50/70 p-3 text-sm">
                                <div class="font-bold text-gray-800">{{ $p->name }} <span class="text-xs text-sky-700">({{ $p->relationship }})</span></div>
                                <div class="text-xs text-gray-600 mt-0.5">📞 {{ $p->phone }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>

