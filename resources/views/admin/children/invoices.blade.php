<x-layouts.admin title="Tagihan · {{ $child->displayName() }}">
    <div class="max-w-4xl mx-auto space-y-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <x-child-avatar :child="$child" size="sm" />
                <div>
                    <h1 class="text-xl font-extrabold text-[#3B3540]">Riwayat Tagihan {{ $child->displayName() }}</h1>
                    <p class="text-xs text-gray-500">Daftar tagihan per sesi penitipan</p>
                </div>
            </div>
            <a href="{{ route('admin.children.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali</a>
        </div>

        @if ($invoices->isEmpty())
            <div class="rounded-3xl bg-white border border-butter-200 p-10 text-center">
                <div class="text-4xl mb-2">🧾</div>
                <p class="font-bold text-gray-700">Belum ada tagihan untuk anak ini.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach ($invoices as $invoice)
                    <div class="rounded-3xl bg-white border border-peach-100 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-base text-[#3B3540]">
                                    Rp{{ number_format((float) $invoice->total_amount, 0, ',', '.') }}
                                </span>
                                @if ($invoice->isPaid())
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-mint-100 text-mint-800">✓ Lunas ({{ $invoice->payment_method?->label() }})</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-butter-100 text-butter-800">Belum Lunas</span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500">
                                {{ $invoice->careSession->checked_in_at->translatedFormat('d M Y, H:i') }} – {{ $invoice->careSession->checked_out_at?->format('H:i') }}
                                · Durasi: {{ $invoice->durationLabel() }}
                                @if ($invoice->overtime_hours > 0)
                                    · Lembur {{ $invoice->overtime_hours }} jam
                                @endif
                            </p>
                        </div>

                        <a href="{{ route('admin.invoices.show', $invoice) }}"
                           class="px-4 py-2 rounded-2xl bg-sky-100 hover:bg-sky-200 text-sky-800 text-xs font-extrabold text-center">
                            Lihat Rincian
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.admin>

