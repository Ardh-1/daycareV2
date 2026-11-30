<x-layouts.admin title="Pengaturan Daycare & Tarif">
    <div class="max-w-2xl mx-auto space-y-5">
        <div>
            <h1 class="text-2xl font-extrabold text-[#3B3540]">⚙️ Pengaturan Daycare & Tarif</h1>
            <p class="text-sm text-gray-500">Tarif global yang digunakan saat menghitung tagihan penjemputan secara otomatis.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="rounded-3xl bg-white border border-lavender-200 p-6 shadow-xs space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Daycare *</label>
                <input type="text" name="daycare_name" value="{{ old('daycare_name', $config['daycare_name']) }}" required
                       class="w-full rounded-2xl border border-lavender-200 px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tarif Harian (Rp) *</label>
                    <input type="number" name="daily_rate" min="0" step="1000" value="{{ old('daily_rate', (int) $config['daily_rate']) }}" required
                           class="w-full rounded-2xl border border-lavender-200 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Durasi Normal (Jam) *</label>
                    <input type="number" name="normal_hours" min="1" max="24" value="{{ old('normal_hours', $config['normal_hours']) }}" required
                           class="w-full rounded-2xl border border-lavender-200 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tarif Lembur per Jam (Rp) *</label>
                    <input type="number" name="overtime_hourly_rate" min="0" step="1000" value="{{ old('overtime_hourly_rate', (int) $config['overtime_hourly_rate']) }}" required
                           class="w-full rounded-2xl border border-lavender-200 px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jam Buka *</label>
                    <input type="time" name="opening_time" value="{{ old('opening_time', $config['opening_time']) }}" required
                           class="w-full rounded-2xl border border-lavender-200 px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="rounded-2xl bg-lavender-50 border border-lavender-100 p-3.5 text-xs text-lavender-800">
                💡 Kelebihan jam dibulatkan ke atas per jam yang sudah berjalan (misal lewat 10 menit = 1 jam lembur). Perubahan tarif hanya berlaku untuk sesi berikutnya dan tidak mengubah tagihan lama.
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-2xl bg-lavender-400 hover:bg-lavender-500 text-white text-sm font-extrabold shadow-sm cursor-pointer">
                    💾 Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>

