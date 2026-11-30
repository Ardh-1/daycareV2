<x-layouts.admin title="Rincian Tagihan #{{ $invoice->id }}">
    <div class="max-w-2xl mx-auto space-y-5">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-extrabold text-[#3B3540]">🧾 Rincian Tagihan #{{ $invoice->id }}</h1>
            <a href="{{ route('admin.children.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali ke Daftar Anak</a>
        </div>

        <div class="rounded-3xl bg-white border border-peach-100 p-6 shadow-xs space-y-5">
            <div class="flex items-center justify-between gap-4 pb-4 border-b border-peach-100">
                <div class="flex items-center gap-3">
                    <x-child-avatar :child="$invoice->careSession->child" size="md" />
                    <div>
                        <h2 class="text-lg font-extrabold text-[#3B3540]">{{ $invoice->careSession->child->name }}</h2>
                        <p class="text-xs text-gray-500">
                            Dijemput oleh: <span class="font-bold text-gray-700">{{ $invoice->careSession->picked_up_by_name ?? '-' }}</span>
                        </p>
                    </div>
                </div>
                @if ($invoice->isPaid())
                    <span class="px-3.5 py-1.5 rounded-full bg-mint-100 text-mint-800 text-xs font-extrabold">
                        ✓ Lunas ({{ $invoice->payment_method?->label() }})
                    </span>
                @else
                    <span class="px-3.5 py-1.5 rounded-full bg-butter-100 text-butter-800 text-xs font-extrabold">
                        Belum Lunas
                    </span>
                @endif
            </div>

            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Jam Masuk</span>
                    <span class="font-bold">{{ $invoice->careSession->checked_in_at->translatedFormat('d M Y, H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Jam Penjemputan</span>
                    <span class="font-bold">{{ $invoice->careSession->checked_out_at?->translatedFormat('d M Y, H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Durasi</span>
                    <span class="font-bold">{{ $invoice->durationLabel() }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-peach-50">
                    <span class="text-gray-600">Tarif Harian (normal {{ $invoice->normal_hours }} jam)</span>
                    <span class="font-bold">Rp{{ number_format((float) $invoice->daily_rate, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">
                        Kelebihan Jam ({{ $invoice->overtime_hours }} jam × Rp{{ number_format((float) $invoice->overtime_hourly_rate, 0, ',', '.') }})
                    </span>
                    <span class="font-bold">Rp{{ number_format((float) $invoice->overtime_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between pt-3 border-t border-peach-200 text-lg font-extrabold text-[#3B3540]">
                    <span>Total Tagihan</span>
                    <span class="text-peach-700">Rp{{ number_format((float) $invoice->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>

            @if (! $invoice->isPaid())
                <div class="pt-4 border-t border-peach-100">
                    <p class="text-xs font-extrabold text-gray-700 mb-3">Konfirmasi Pembayaran:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <form method="POST" action="{{ route('admin.invoices.mark-paid', $invoice) }}">
                            @csrf
                            <input type="hidden" name="payment_method" value="cash">
                            <button type="submit" class="w-full py-3 rounded-2xl bg-mint-400 hover:bg-mint-500 text-white font-extrabold text-sm cursor-pointer shadow-xs">
                                💵 Tandai Lunas (Tunai)
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.invoices.mark-paid', $invoice) }}">
                            @csrf
                            <input type="hidden" name="payment_method" value="transfer">
                            <button type="submit" class="w-full py-3 rounded-2xl bg-sky-400 hover:bg-sky-500 text-white font-extrabold text-sm cursor-pointer shadow-xs">
                                🏦 Tandai Lunas (Transfer)
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="rounded-2xl bg-mint-50 border border-mint-200 p-4 text-xs text-mint-800">
                    Dibayar melalui <strong>{{ $invoice->payment_method?->label() }}</strong> pada {{ $invoice->paid_at?->translatedFormat('d M Y, H:i') }}
                    @if ($invoice->confirmedByUser)
                        (dikonfirmasi oleh {{ $invoice->confirmedByUser->name }})
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>

