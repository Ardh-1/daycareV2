<x-layouts.mobile :title="$child->displayName()" :subtitle="$activeSession ? 'Hadir sejak '.$activeSession->checked_in_at->format('H:i') : 'Belum hadir hari ini'" :back-url="route('caregiver.children.index')" :realtime-channel="'caregiver.'.auth()->id()" realtime-type="private">
    <div class="space-y-5">
        {{-- Profil Ringkas & Alergi --}}
        <div class="rounded-3xl bg-white border border-peach-100 p-4 shadow-xs flex items-center gap-3.5">
            <x-child-avatar :child="$child" size="md" />
            <div class="min-w-0 flex-1">
                <h2 class="font-extrabold text-base text-[#3B3540] truncate">{{ $child->name }}</h2>
                <p class="text-xs text-gray-500">{{ $child->gender->label() }} · {{ $child->ageLabel() }}</p>
            </div>
        </div>

        @if ($child->hasHealthAlerts())
            <div class="rounded-3xl bg-rose-50 border-2 border-rose-200 p-4 space-y-1.5">
                <div class="text-xs font-extrabold uppercase tracking-wide text-rose-700">⚠️ Perhatian Alergi & Kesehatan</div>
                @if ($child->allergies)
                    <p class="text-sm font-bold text-rose-900">Alergi: {{ $child->allergies }}</p>
                @endif
                @if ($child->medical_notes)
                    <p class="text-xs text-rose-800">Catatan Medis: {{ $child->medical_notes }}</p>
                @endif
            </div>
        @endif

        {{-- 4 Tombol Besar Input Cepat + Catatan --}}
        <section class="rounded-3xl bg-white border border-peach-100 p-4 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-[#3B3540]">✨ Input Cepat Log Harian</h3>
                @if (! $activeSession)
                    <span class="text-[11px] font-bold text-gray-400">Aktif saat anak hadir</span>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" onclick="openLogSheet('meal')" @disabled(! $activeSession)
                        class="rounded-2xl py-4 px-3 bg-peach-100 hover:bg-peach-200 disabled:opacity-40 disabled:cursor-not-allowed text-peach-900 font-extrabold text-sm flex flex-col items-center gap-1 transition cursor-pointer">
                    <span class="text-2xl">🍽️</span>
                    <span>Makan</span>
                </button>
                <button type="button" onclick="openLogSheet('sleep')" @disabled(! $activeSession)
                        class="rounded-2xl py-4 px-3 bg-lavender-100 hover:bg-lavender-200 disabled:opacity-40 disabled:cursor-not-allowed text-lavender-900 font-extrabold text-sm flex flex-col items-center gap-1 transition cursor-pointer">
                    <span class="text-2xl">😴</span>
                    <span>Tidur</span>
                </button>
                <button type="button" onclick="openLogSheet('toilet')" @disabled(! $activeSession)
                        class="rounded-2xl py-4 px-3 bg-sky-100 hover:bg-sky-200 disabled:opacity-40 disabled:cursor-not-allowed text-sky-900 font-extrabold text-sm flex flex-col items-center gap-1 transition cursor-pointer">
                    <span class="text-2xl">🚽</span>
                    <span>Buang Air</span>
                </button>
                <button type="button" onclick="openLogSheet('medicine')" @disabled(! $activeSession)
                        class="rounded-2xl py-4 px-3 bg-rose-100 hover:bg-rose-200 disabled:opacity-40 disabled:cursor-not-allowed text-rose-900 font-extrabold text-sm flex flex-col items-center gap-1 transition cursor-pointer">
                    <span class="text-2xl">💊</span>
                    <span>Minum Obat</span>
                </button>
            </div>

            <button type="button" onclick="openLogSheet('note')" @disabled(! $activeSession)
                    class="w-full py-3 rounded-2xl bg-butter-100 hover:bg-butter-200 disabled:opacity-40 disabled:cursor-not-allowed text-butter-800 font-extrabold text-sm flex items-center justify-center gap-2 transition cursor-pointer">
                <span>📝</span>
                <span>Tambah Catatan Lainnya + Foto</span>
            </button>
        </section>

        {{-- Timeline Log Harian --}}
        <section class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm font-extrabold text-[#3B3540]">📋 Timeline Log</h3>
                <form method="GET" action="{{ route('caregiver.children.show', $child) }}">
                    <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()"
                           class="rounded-xl border border-peach-200 bg-white px-2.5 py-1 text-xs font-bold text-gray-700">
                </form>
            </div>

            <div data-realtime-sync="caregiver-child-logs">
            @if ($logs->isEmpty())
                <div class="rounded-3xl bg-white border border-peach-100 p-6 text-center text-xs text-gray-500">
                    Belum ada log aktivitas pada tanggal ini.
                </div>
            @else
                <div class="space-y-2.5">
                    @foreach ($logs as $log)
                        <div class="rounded-2xl bg-white border border-peach-100 p-3.5 shadow-xs flex gap-3">
                            <div class="w-10 h-10 rounded-xl border flex items-center justify-center text-lg shrink-0 {{ $log->type->badgeClasses() }}">
                                {{ $log->type->emoji() }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-extrabold text-xs text-[#3B3540]">{{ $log->type->label() }}</span>
                                    <span class="text-[11px] font-bold text-gray-400">{{ $log->logged_at->format('H:i') }}</span>
                                </div>
                                @if ($log->summaryText() !== '')
                                    <p class="text-xs font-bold text-gray-700 mt-0.5">{{ $log->summaryText() }}</p>
                                @endif
                                @if ($log->note)
                                    <p class="text-xs text-gray-600 mt-1">{{ $log->note }}</p>
                                @endif
                                @if ($log->photoUrl())
                                    <img src="{{ $log->photoUrl() }}" alt="Foto aktivitas" class="mt-2 rounded-xl max-h-48 object-cover border border-peach-100">
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            </div>
        </section>

        {{-- Catatan Orang Tua (untuk Caregiver) --}}
        <section class="rounded-3xl bg-white border border-mint-200 p-4 shadow-xs space-y-3">
            <h3 class="text-sm font-extrabold text-mint-800">💬 Catatan dari Orang Tua</h3>

            <div data-realtime-sync="caregiver-child-notes">
            @if ($notes->isEmpty())
                <p class="text-xs text-gray-500 text-center py-3">Belum ada catatan dari orang tua.</p>
            @else
                <div class="space-y-2.5">
                    @foreach ($notes as $note)
                        @php $isMe = $note->sender_type === \App\Enums\NoteSenderType::Caregiver; @endphp
                        <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[85%] rounded-2xl px-3.5 py-2.5 text-xs {{ $isMe ? 'bg-mint-100 text-mint-900' : 'bg-cream-100 text-gray-800 border border-cream-200' }}">
                                <div class="text-[10px] font-extrabold mb-0.5 opacity-75">
                                    {{ $note->senderName() }} · {{ $note->created_at->format('d/m H:i') }}
                                </div>
                                <p class="whitespace-pre-line">{{ $note->body }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            </div>

            <form method="POST" action="{{ route('caregiver.children.notes.store', $child) }}" class="pt-2 border-t border-mint-100 flex gap-2">
                @csrf
                <input type="text" name="body" required placeholder="Balas orang tua..."
                       class="flex-1 rounded-2xl border border-mint-200 px-3.5 py-2 text-xs focus:border-mint-400 focus:outline-none">
                <button type="submit" class="px-4 py-2 rounded-2xl bg-mint-400 hover:bg-mint-500 text-white text-xs font-extrabold cursor-pointer">
                    Kirim
                </button>
            </form>
        </section>
    </div>

    {{-- Bottom Sheet Modal untuk Input Cepat --}}
    @if ($activeSession)
        <div id="log-sheet-backdrop" class="fixed inset-0 z-50 hidden bg-black/40 backdrop-blur-xs flex items-end justify-center">
            <div class="w-full max-w-lg rounded-t-3xl bg-white p-5 pb-7 shadow-xl max-h-[88vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h4 id="sheet-title" class="text-base font-extrabold text-[#3B3540]">Input Log</h4>
                    <button type="button" onclick="closeLogSheet()" class="w-8 h-8 rounded-full bg-cream-100 text-gray-600 font-bold cursor-pointer">✕</button>
                </div>

                <form method="POST" action="{{ route('caregiver.children.logs.store', $child) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="type" id="sheet-type" value="meal">

                    {{-- Panel Makan --}}
                    <div data-panel="meal" class="sheet-panel hidden space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Menu Makanan</label>
                            <input type="text" name="details[menu]" placeholder="Contoh: Nasi sup ayam, buah pisang..."
                                   class="w-full rounded-2xl border border-peach-200 px-3.5 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Porsi</label>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach (['habis' => '😋 Habis', 'setengah' => '🙂 Setengah', 'sedikit' => '🤏 Sedikit', 'tidak_mau' => '🙅 Tidak Mau'] as $val => $lbl)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="details[portion]" value="{{ $val }}" class="peer sr-only" @checked($val === 'habis')>
                                        <div class="rounded-2xl border-2 border-peach-100 peer-checked:border-peach-400 peer-checked:bg-peach-50 py-2.5 text-center text-xs font-extrabold">
                                            {{ $lbl }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Panel Tidur --}}
                    <div data-panel="sleep" class="sheet-panel hidden space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Mulai Tidur</label>
                                <input type="time" name="details[started_at]" value="{{ now()->format('H:i') }}"
                                       class="w-full rounded-2xl border border-lavender-200 px-3.5 py-2.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Bangun (Opsional)</label>
                                <input type="time" name="details[ended_at]"
                                       class="w-full rounded-2xl border border-lavender-200 px-3.5 py-2.5 text-sm">
                            </div>
                        </div>
                    </div>

                    {{-- Panel Buang Air --}}
                    <div data-panel="toilet" class="sheet-panel hidden space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Jenis</label>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach (['BAK' => '💧 BAK (Pipis)', 'BAB' => '💩 BAB'] as $val => $lbl)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="details[kind]" value="{{ $val }}" class="peer sr-only" @checked($val === 'BAK')>
                                        <div class="rounded-2xl border-2 border-sky-100 peer-checked:border-sky-400 peer-checked:bg-sky-50 py-2.5 text-center text-xs font-extrabold">
                                            {{ $lbl }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1.5">Kondisi</label>
                            <div class="grid grid-cols-3 gap-2">
                                @foreach (['normal' => 'Normal', 'cair' => 'Cair', 'keras' => 'Keras'] as $val => $lbl)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="details[condition]" value="{{ $val }}" class="peer sr-only" @checked($val === 'normal')>
                                        <div class="rounded-2xl border-2 border-sky-100 peer-checked:border-sky-400 peer-checked:bg-sky-50 py-2 text-center text-xs font-extrabold">
                                            {{ $lbl }}
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <label class="flex items-center gap-2 text-xs font-bold text-gray-700 cursor-pointer">
                            <input type="checkbox" name="details[diaper_changed]" value="1" checked class="rounded border-sky-300 text-sky-500">
                            <span>Ganti popok</span>
                        </label>
                    </div>

                    {{-- Panel Minum Obat --}}
                    <div data-panel="medicine" class="sheet-panel hidden space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Obat</label>
                            <input type="text" name="details[medicine_name]" placeholder="Contoh: Paracetamol sirup"
                                   class="w-full rounded-2xl border border-rose-200 px-3.5 py-2.5 text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Dosis</label>
                                <input type="text" name="details[dosage]" placeholder="5 ml / 1 sdt"
                                       class="w-full rounded-2xl border border-rose-200 px-3.5 py-2.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Jam Minum</label>
                                <input type="time" name="details[time]" value="{{ now()->format('H:i') }}"
                                       class="w-full rounded-2xl border border-rose-200 px-3.5 py-2.5 text-sm">
                            </div>
                        </div>
                    </div>

                    {{-- Catatan & Foto (semua tipe) --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1" id="sheet-note-label">Catatan Tambahan (Opsional)</label>
                        <textarea name="note" id="sheet-note" rows="2" placeholder="Tulis catatan singkat..."
                                  class="w-full rounded-2xl border border-peach-200 px-3.5 py-2.5 text-sm"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Jam Catat</label>
                            <input type="time" name="logged_at" value="{{ now()->format('H:i') }}"
                                   class="w-full rounded-2xl border border-peach-200 px-3 py-2 text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Foto (Opsional)</label>
                            <input type="file" name="photo" accept="image/*"
                                   class="w-full rounded-2xl border border-peach-200 px-2 py-1.5 text-xs">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-2xl bg-peach-400 hover:bg-peach-500 text-white font-extrabold text-sm shadow-sm cursor-pointer">
                        💾 Simpan Log
                    </button>
                </form>
            </div>
        </div>

        <script>
            const titles = {
                meal: '🍽️ Input Makan',
                sleep: '😴 Input Tidur',
                toilet: '🚽 Input Buang Air',
                medicine: '💊 Input Minum Obat',
                note: '📝 Tambah Catatan',
            };

            function openLogSheet(type) {
                document.getElementById('sheet-type').value = type;
                document.getElementById('sheet-title').textContent = titles[type] || 'Input Log';
                document.querySelectorAll('.sheet-panel').forEach((el) => {
                    const active = el.getAttribute('data-panel') === type;
                    el.classList.toggle('hidden', !active);
                    el.querySelectorAll('input, select, textarea').forEach((input) => {
                        input.disabled = !active;
                    });
                });
                const noteField = document.getElementById('sheet-note');
                const noteLabel = document.getElementById('sheet-note-label');
                noteField.required = type === 'note';
                noteLabel.textContent = type === 'note' ? 'Isi Catatan *' : 'Catatan Tambahan (Opsional)';
                document.getElementById('log-sheet-backdrop').classList.remove('hidden');
            }

            function closeLogSheet() {
                document.getElementById('log-sheet-backdrop').classList.add('hidden');
            }
        </script>
    @endif
</x-layouts.mobile>

