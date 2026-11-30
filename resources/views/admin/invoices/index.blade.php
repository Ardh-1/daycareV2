<x-layouts.admin title="Rekap Tagihan">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-[#3B3540]">🧾 Rekap Tagihan</h1>
                <p class="text-sm text-gray-500">Semua tagihan sesi penitipan.</p>
            </div>
        </div>

        {{-- Ringkasan Total --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-3xl bg-mint-50 border border-mint-200 p-4">
                <div class="text-xs font-bold text-mint-700">Total Lunas</div>
                <div class="text-xl font-extrabold text-mint-800">Rp{{ number_format((float) $totals['paid'], 0, ',', '.') }}</div>
            </div>
            <div class="rounded-3xl bg-butter-50 border border-butter-200 p-4">
                <div class="text-xs font-bold text-butter-700">Total Belum Lunas</div>
                <div class="text-xl font-extrabold text-butter-800">Rp{{ number_format((float) $totals['unpaid'], 0, ',', '.') }}</div>
            </div>
            <div class="rounded-3xl bg-sky-50 border border-sky-200 p-4">
                <div class="text-xs font-bold text-sky-700">Jumlah Tagihan</div>
                <div class="text-xl font-extrabold text-sky-800">{{ $totals['count'] }}</div>
            </div>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.invoices.index') }}" class="rounded-2xl bg-white border border-sky-100 p-4 flex flex-wrap items-end gap-3 shadow-xs">
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Status</label>
                <select name="status" class="rounded-xl border border-sky-200 px-3 py-2 text-sm font-semibold">
                    <option value="all" @selected($status === 'all')>Semua</option>
                    <option value="unpaid" @selected($status === 'unpaid')>Belum Lunas</option>
                    <option value="paid" @selected($status === 'paid')>Lunas</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $dateFrom }}" class="rounded-xl border border-sky-200 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $dateTo }}" class="rounded-xl border border-sky-200 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-sky-400 hover:bg-sky-500 text-white text-sm font-extrabold cursor-pointer">
                Terapkan
            </button>
        </form>

        {{-- Daftar Tagihan --}}
        @if ($invoices->isEmpty())
            <div class="rounded-3xl bg-white border border-peach-100 p-10 text-center">
                <div class="text-4xl mb-2">🧾</div>
                <p class="font-bold text-gray-700">Belum ada tagihan yang sesuai filter.</p>
            </div>
        @else
            <div class="rounded-3xl bg-white border border-peach-100 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-cream-100 text-xs font-extrabold uppercase text-gray-600">
                            <tr>
                                <th class="px-5 py-3.5">Anak</th>
                                <th class="px-5 py-3.5">Tanggal & Durasi</th>
                                <th class="px-5 py-3.5">Total</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-peach-50">
                            @foreach ($invoices as $invoice)
                                <tr class="hover:bg-cream-50/70">
                                    <td class="px-5 py-3.5 font-bold text-[#3B3540]">
                                        {{ $invoice->careSession->child->displayName() }}
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-gray-600">
                                        {{ $invoice->careSession->checked_in_at->translatedFormat('d M Y') }} · {{ $invoice->durationLabel() }}
                                    </td>
                                    <td class="px-5 py-3.5 font-extrabold">
                                        Rp{{ number_format((float) $invoice->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        @if ($invoice->isPaid())
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-mint-100 text-mint-800">
                                                ✓ Lunas ({{ $invoice->payment_method?->label() }})
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-butter-100 text-butter-800">
                                                Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a href="{{ route('admin.invoices.show', $invoice) }}"
                                           class="px-3.5 py-1.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-sky-800 text-xs font-extrabold">
                                            Rincian
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-layouts.admin>

