<x-layouts.mobile :title="$session->child->displayName()" :subtitle="$daycareName" :noindex="true" :realtime-channel="'session.'.$session->access_token_hash" realtime-type="public">
    <div class="space-y-5">
        {{-- TAB: BERANDA --}}
        @if ($activeTab === 'beranda')
            <div data-realtime-sync="parent-beranda" class="space-y-5">
            {{-- Status Anak --}}
            <div class="rounded-3xl bg-white border border-peach-100 p-4 shadow-xs flex items-center gap-3.5">
                <x-child-avatar :child="$session->child" size="md" />
                <div class="min-w-0 flex-1">
                    <h2 class="font-extrabold text-base text-[#3B3540] truncate">{{ $session->child->name }}</h2>
                    <p class="text-xs text-gray-500">
                        Check-in: {{ $session->checked_in_at->format('H:i') }} · Caregiver: {{ $session->caregiver?->name ?? '-' }}
                    </p>
                    <div class="mt-1.5">
                        @if ($session->isActive())
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-mint-100 text-mint-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-mint-500"></span> Sedang di Daycare
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-sky-100 text-sky-800">
                                ✓ Dijemput {{ $session->checked_out_at?->format('H:i') }} oleh {{ $session->picked_up_by_name }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kode Penjemputan 5 Digit (BESAR) --}}
            @if ($session->isActive())
                <div class="rounded-3xl bg-gradient-to-br from-lavender-100 via-peach-50 to-butter-100 border-2 border-lavender-200 p-5 text-center shadow-xs">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-lavender-700">🔑 Kode Verifikasi Penjemputan</div>
                    <div class="mt-2 flex items-center justify-center gap-2">
                        @foreach (str_split((string) $session->pickup_code) as $digit)
                            <span class="w-11 h-14 rounded-2xl bg-white border-2 border-lavender-300 text-2xl font-extrabold text-[#3B3540] flex items-center justify-center shadow-xs">
                                {{ $digit }}
                            </span>
                        @endforeach
                    </div>
                    <p class="text-xs text-gray-600 mt-3">
                        Tunjukkan 5 digit kode ini kepada Admin saat menjemput {{ $session->child->displayName() }}.
                    </p>
                </div>
            @endif

            {{-- Timeline Log Harian --}}
            <section class="space-y-3">
                <h3 class="text-sm font-extrabold text-[#3B3540]">📋 Log Harian Hari Ini</h3>

                @if ($session->dailyLogs->isEmpty())
                    <div class="rounded-3xl bg-white border border-peach-100 p-8 text-center text-xs text-gray-500">
                        <div class="text-3xl mb-2">🌈</div>
                        Belum ada aktivitas yang dicatat caregiver hari ini.
                    </div>
                @else
                    <div class="space-y-2.5">
                        @foreach ($session->dailyLogs as $log)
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
                                        <img src="{{ $log->photoUrl() }}" alt="Foto aktivitas" class="mt-2 rounded-xl max-h-56 object-cover border border-peach-100">
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
            </div>

        {{-- TAB: CATATAN --}}
        @elseif ($activeTab === 'catatan')
            <section class="rounded-3xl bg-white border border-peach-100 p-4 shadow-xs space-y-4">
                <h2 class="text-sm font-extrabold text-[#3B3540]">💬 Kirim Catatan ke Caregiver / Admin</h2>

                <form method="POST" action="{{ route('parent.session.notes.store', $token) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Ditujukan ke:</label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="recipient" value="caregiver" checked class="peer sr-only">
                                <div class="rounded-2xl border-2 border-mint-100 peer-checked:border-mint-400 peer-checked:bg-mint-50 py-2.5 text-center text-xs font-extrabold text-mint-800">
                                    🧸 Caregiver
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="recipient" value="admin" class="peer sr-only">
                                <div class="rounded-2xl border-2 border-peach-100 peer-checked:border-peach-400 peer-checked:bg-peach-50 py-2.5 text-center text-xs font-extrabold text-peach-800">
                                    🏫 Admin
                                </div>
                            </label>
                        </div>
                    </div>

                    <textarea name="body" rows="3" required placeholder="Tulis pesan untuk caregiver atau admin..."
                              class="w-full rounded-2xl border border-peach-200 px-3.5 py-2.5 text-sm focus:border-peach-400 focus:outline-none"></textarea>

                    <button type="submit" class="w-full py-2.5 rounded-2xl bg-peach-400 hover:bg-peach-500 text-white font-extrabold text-sm cursor-pointer shadow-xs">
                        Kirim Catatan ✨
                    </button>
                </form>
            </section>

            <section class="space-y-2.5" data-realtime-sync="parent-notes">
                <h3 class="text-sm font-extrabold text-[#3B3540]">Riwayat Percakapan</h3>

                @if ($session->notes->isEmpty())
                    <div class="rounded-3xl bg-white border border-peach-100 p-6 text-center text-xs text-gray-500">
                        Belum ada catatan pada sesi ini.
                    </div>
                @else
                    @foreach ($session->notes as $note)
                        @php $isParent = $note->sender_type === \App\Enums\NoteSenderType::Parent; @endphp
                        <div class="flex {{ $isParent ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[85%] rounded-2xl px-3.5 py-2.5 text-xs {{ $isParent ? 'bg-peach-100 text-peach-900' : 'bg-white border border-mint-200 text-gray-800' }}">
                                <div class="text-[10px] font-extrabold mb-0.5 opacity-75">
                                    {{ $note->senderName() }}
                                    @if ($isParent)
                                        → {{ $note->recipient->label() }}
                                    @endif
                                    · {{ $note->created_at->format('H:i') }}
                                </div>
                                <p class="whitespace-pre-line">{{ $note->body }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </section>

        {{-- TAB: TAGIHAN --}}
        @else
            <section data-realtime-sync="parent-invoice" class="rounded-3xl bg-white border border-butter-200 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-[#3B3540]">🧾 Rincian Tagihan</h2>
                    @if ($session->invoice)
                        @if ($session->invoice->isPaid())
                            <span class="px-3 py-1 rounded-full bg-mint-100 text-mint-800 text-xs font-extrabold">✓ Lunas</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-butter-100 text-butter-800 text-xs font-extrabold">Belum Lunas</span>
                        @endif
                    @else
                        <span class="px-3 py-1 rounded-full bg-sky-100 text-sky-800 text-xs font-extrabold">Estimasi</span>
                    @endif
                </div>

                @if ($session->invoice)
                    @php $inv = $session->invoice; @endphp
                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jam Masuk</span>
                            <span class="font-bold">{{ $session->checked_in_at->format('H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jam Penjemputan</span>
                            <span class="font-bold">{{ $session->checked_out_at?->format('H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Durasi</span>
                            <span class="font-bold">{{ $inv->durationLabel() }}</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-peach-50">
                            <span class="text-gray-600">Tarif Harian (normal {{ $inv->normal_hours }} jam)</span>
                            <span class="font-bold">Rp{{ number_format((float) $inv->daily_rate, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Lembur ({{ $inv->overtime_hours }} jam × Rp{{ number_format((float) $inv->overtime_hourly_rate, 0, ',', '.') }})</span>
                            <span class="font-bold">Rp{{ number_format((float) $inv->overtime_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-butter-200 text-base font-extrabold">
                            <span>Total Tagihan</span>
                            <span class="text-peach-700">Rp{{ number_format((float) $inv->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if ($inv->isPaid())
                        <div class="rounded-2xl bg-mint-50 border border-mint-200 p-3 text-xs text-mint-800">
                            Terima kasih! Pembayaran via <strong>{{ $inv->payment_method?->label() }}</strong> telah dikonfirmasi pada {{ $inv->paid_at?->translatedFormat('d M Y, H:i') }}.
                        </div>
                    @else
                        <div class="rounded-2xl bg-butter-50 border border-butter-200 p-3 text-xs text-butter-800">
                            Silakan lakukan pembayaran tunai atau transfer melalui Admin daycare.
                        </div>
                    @endif
                @elseif ($estimatedBilling)
                    <div class="space-y-2.5 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jam Masuk</span>
                            <span class="font-bold">{{ $session->checked_in_at->format('H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Durasi berjalan</span>
                            <span class="font-bold">{{ intdiv($estimatedBilling['duration_minutes'], 60) }} jam {{ $estimatedBilling['duration_minutes'] % 60 }} menit</span>
                        </div>
                        <div class="flex justify-between pt-2 border-t border-peach-50">
                            <span class="text-gray-600">Tarif Harian (normal {{ $estimatedBilling['normal_hours'] }} jam)</span>
                            <span class="font-bold">Rp{{ number_format($estimatedBilling['daily_rate'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Estimasi Lembur ({{ $estimatedBilling['overtime_hours'] }} jam)</span>
                            <span class="font-bold">Rp{{ number_format($estimatedBilling['overtime_amount'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-butter-200 text-base font-extrabold">
                            <span>Total Estimasi</span>
                            <span class="text-peach-700">Rp{{ number_format($estimatedBilling['total_amount'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500">Tagihan final akan dihitung otomatis saat penjemputan selesai diverifikasi.</p>
                @endif
            </section>
        @endif
    </div>

    {{-- Bottom Navigation Orang Tua --}}
    <nav class="fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-peach-100">
        <div class="max-w-lg mx-auto grid grid-cols-3 py-2 px-3 gap-1">
            <a href="{{ route('parent.session.show', ['token' => $token, 'tab' => 'beranda']) }}"
               class="flex flex-col items-center py-1.5 rounded-2xl text-xs font-extrabold transition {{ $activeTab === 'beranda' ? 'bg-peach-100 text-peach-800' : 'text-gray-500' }}">
                <span class="text-lg">🏠</span>
                <span>Beranda</span>
            </a>
            <a href="{{ route('parent.session.show', ['token' => $token, 'tab' => 'catatan']) }}"
               class="flex flex-col items-center py-1.5 rounded-2xl text-xs font-extrabold transition {{ $activeTab === 'catatan' ? 'bg-mint-100 text-mint-800' : 'text-gray-500' }}">
                <span class="text-lg">💬</span>
                <span>Catatan</span>
            </a>
            <a href="{{ route('parent.session.show', ['token' => $token, 'tab' => 'tagihan']) }}"
               class="flex flex-col items-center py-1.5 rounded-2xl text-xs font-extrabold transition {{ $activeTab === 'tagihan' ? 'bg-butter-100 text-butter-800' : 'text-gray-500' }}">
                <span class="text-lg">🧾</span>
                <span>Tagihan</span>
            </a>
        </div>
    </nav>
</x-layouts.mobile>

