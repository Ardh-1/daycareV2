<x-layouts.admin title="Penjemputan · {{ $session->child->displayName() }}">
    <div class="max-w-2xl mx-auto space-y-5">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-extrabold text-[#3B3540]">🚗 Verifikasi Penjemputan</h1>
            <a href="{{ route('admin.children.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali</a>
        </div>

        {{-- Info Anak & Estimasi Biaya --}}
        <div class="rounded-3xl bg-white border border-sky-200 p-5 shadow-xs space-y-4">
            <div class="flex items-center gap-3.5">
                <x-child-avatar :child="$session->child" size="md" />
                <div>
                    <h2 class="text-lg font-extrabold text-[#3B3540]">{{ $session->child->name }}</h2>
                    <p class="text-xs text-gray-500">
                        Check-in: {{ $session->checked_in_at->format('H:i') }} · Caregiver: {{ $session->caregiver?->name ?? '-' }}
                    </p>
                </div>
            </div>

            <div class="rounded-2xl bg-sky-50 border border-sky-100 p-4 text-sm space-y-1.5">
                <div class="text-xs font-extrabold uppercase tracking-wide text-sky-700 mb-1">Estimasi Biaya Saat Ini</div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Durasi berjalan</span>
                    <span class="font-bold">{{ intdiv($preview['duration_minutes'], 60) }} jam {{ $preview['duration_minutes'] % 60 }} menit</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tarif harian (maks. {{ $preview['normal_hours'] }} jam)</span>
                    <span class="font-bold">Rp{{ number_format($preview['daily_rate'], 0, ',', '.') }}</span>
                </div>
                @if ($preview['overtime_hours'] > 0)
                    <div class="flex justify-between text-peach-700">
                        <span>Lembur ({{ $preview['overtime_hours'] }} jam × Rp{{ number_format($preview['overtime_hourly_rate'], 0, ',', '.') }})</span>
                        <span class="font-bold">Rp{{ number_format($preview['overtime_amount'], 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between pt-2 border-t border-sky-200 text-base font-extrabold text-sky-900">
                    <span>Total Estimasi</span>
                    <span>Rp{{ number_format($preview['total_amount'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Form Verifikasi --}}
        @if ($session->isLocked())
            <div class="rounded-3xl bg-rose-50 border border-rose-200 p-6 text-center space-y-3">
                <div class="text-4xl">🔒</div>
                <h3 class="text-base font-extrabold text-rose-800">Verifikasi Terkunci (5× Salah Kode)</h3>
                <p class="text-sm text-rose-700">Buat ulang kode penjemputan terlebih dahulu. Kode baru akan langsung tampil di halaman link orang tua.</p>
                <form method="POST" action="{{ route('admin.sessions.regenerate-code', $session) }}">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-2xl bg-rose-500 hover:bg-rose-600 text-white font-extrabold text-sm cursor-pointer">
                        🔄 Buat Ulang Kode Penjemputan
                    </button>
                </form>
            </div>
        @else
            <form method="POST" action="{{ route('admin.sessions.pickup.verify', $session) }}" id="pickup-form"
                  class="rounded-3xl bg-white border border-peach-100 p-6 shadow-xs space-y-5">
                @csrf

                <div>
                    <label for="picked_up_by_name" class="block text-sm font-extrabold text-gray-800 mb-1.5">
                        1. Pilih Penjemput *
                    </label>
                    <select id="picked_up_by_name" name="picked_up_by_name" required
                            class="w-full rounded-2xl border border-peach-200 bg-cream-50/40 px-4 py-3 text-sm font-semibold focus:border-peach-400 focus:bg-white focus:outline-none">
                        <option value="">-- Pilih orang tua / penjemput diizinkan --</option>
                        @foreach ($candidates as $candidate)
                            <option value="{{ $candidate['name'] }}" @selected(old('picked_up_by_name') === $candidate['name'])>
                                {{ $candidate['label'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-extrabold text-gray-800 mb-1.5">
                        2. Masukkan Kode Verifikasi 5 Digit dari HP Orang Tua *
                    </label>
                    <p class="text-xs text-gray-500 mb-3">
                        Sisa percobaan: <span class="font-bold text-peach-700">{{ $session->remainingAttempts() }} kali</span>
                    </p>

                    <input type="hidden" name="pickup_code" id="pickup_code_hidden" value="{{ old('pickup_code') }}">

                    <div class="flex items-center justify-center gap-2.5 sm:gap-3" id="otp-boxes">
                        @for ($i = 0; $i < 5; $i++)
                            <input type="text" inputmode="numeric" maxlength="1" pattern="[0-9]"
                                   data-otp-index="{{ $i }}"
                                   class="otp-digit w-12 h-14 sm:w-14 sm:h-16 text-center text-2xl font-extrabold rounded-2xl border-2 border-peach-200 bg-cream-50 focus:border-peach-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-peach-200">
                        @endfor
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-2xl bg-sky-400 hover:bg-sky-500 text-white font-extrabold text-sm shadow-sm transition cursor-pointer">
                    ✓ Verifikasi & Selesaikan Penjemputan
                </button>
            </form>

            <script>
                (function () {
                    const digits = Array.from(document.querySelectorAll('.otp-digit'));
                    const hidden = document.getElementById('pickup_code_hidden');

                    function syncHidden() {
                        hidden.value = digits.map((d) => d.value.replace(/\D/g, '')).join('');
                    }

                    digits.forEach((input, idx) => {
                        input.addEventListener('input', (e) => {
                            const val = e.target.value.replace(/\D/g, '');
                            e.target.value = val.slice(-1);
                            syncHidden();
                            if (val && idx < digits.length - 1) {
                                digits[idx + 1].focus();
                            }
                        });

                        input.addEventListener('keydown', (e) => {
                            if (e.key === 'Backspace' && !input.value && idx > 0) {
                                digits[idx - 1].focus();
                            }
                        });

                        input.addEventListener('paste', (e) => {
                            e.preventDefault();
                            const pasted = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 5);
                            pasted.split('').forEach((ch, i) => {
                                if (digits[i]) digits[i].value = ch;
                            });
                            syncHidden();
                            const nextIdx = Math.min(pasted.length, digits.length - 1);
                            digits[nextIdx].focus();
                        });
                    });
                })();
            </script>
        @endif
    </div>
</x-layouts.admin>

