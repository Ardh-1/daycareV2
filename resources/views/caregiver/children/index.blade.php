<x-layouts.mobile :title="auth()->user()->name" subtitle="Caregiver · Anak Saya" :show-logout="true" :realtime-channel="'caregiver.'.auth()->id()" realtime-type="private">
    <div data-realtime-sync="caregiver-children-grid">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-sm font-extrabold text-gray-700">Anak yang Ditugaskan ({{ $children->count() }})</h2>
        <span class="text-xs font-bold text-mint-700 bg-mint-100 px-2.5 py-1 rounded-full">
            Hadir: {{ $children->filter(fn ($c) => $c->activeSession !== null)->count() }}
        </span>
    </div>

    @if ($children->isEmpty())
        <div class="rounded-3xl bg-white border border-peach-100 p-10 text-center shadow-xs">
            <div class="text-4xl mb-2">🧸</div>
            <p class="font-extrabold text-gray-700">Belum ada anak yang ditugaskan</p>
            <p class="text-xs text-gray-500 mt-1">Hubungi Admin untuk mengatur penugasan anak Anda.</p>
        </div>
    @else
        {{-- Grid 2 kolom di HP, 3 kolom di tablet --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
            @foreach ($children as $child)
                @php
                    $isPresent = $child->activeSession !== null;
                @endphp
                <a href="{{ route('caregiver.children.show', $child) }}"
                   class="relative rounded-3xl bg-white border {{ $isPresent ? 'border-mint-300 shadow-sm' : 'border-peach-100 opacity-85' }} p-4 flex flex-col items-center text-center gap-2.5 active:scale-[0.98] transition">

                    {{-- Badge Catatan Belum Dibaca --}}
                    @if ($child->unread_caregiver_notes_count > 0)
                        <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-rose-500 text-white text-[11px] font-extrabold shadow-xs">
                            💬 {{ $child->unread_caregiver_notes_count }}
                        </span>
                    @endif

                    <x-child-avatar :child="$child" size="lg" />

                    <div class="w-full min-w-0">
                        <h3 class="font-extrabold text-sm text-[#3B3540] truncate">{{ $child->displayName() }}</h3>
                        <p class="text-[11px] text-gray-500">{{ $child->ageLabel() }}</p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-1">
                        @if ($isPresent)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-mint-100 text-mint-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-mint-500"></span>
                                Hadir
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-cream-100 text-gray-500">
                                ○ Belum hadir
                            </span>
                        @endif

                        @if ($child->hasHealthAlerts())
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200">
                                ⚠️ Alergi
                            </span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
    </div>
</x-layouts.mobile>

