<x-layouts.admin title="Edit Caregiver">
    <div class="max-w-xl mx-auto">
        <div class="mb-5 flex items-center justify-between">
            <h1 class="text-2xl font-extrabold text-[#3B3540]">Edit {{ $caregiver->name }}</h1>
            <a href="{{ route('admin.caregivers.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali</a>
        </div>

        <form method="POST" action="{{ route('admin.caregivers.update', $caregiver) }}" class="rounded-3xl bg-white border border-mint-200 p-6 shadow-xs space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $caregiver->name) }}" required
                       class="w-full rounded-2xl border border-mint-200 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $caregiver->email) }}" required
                       class="w-full rounded-2xl border border-mint-200 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone', $caregiver->phone) }}"
                       class="w-full rounded-2xl border border-mint-200 px-4 py-2.5 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Kata Sandi Baru (Opsional)</label>
                    <input type="password" name="password"
                           class="w-full rounded-2xl border border-mint-200 px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation"
                           class="w-full rounded-2xl border border-mint-200 px-4 py-2.5 text-sm">
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <a href="{{ route('admin.caregivers.index') }}" class="px-4 py-2.5 rounded-2xl bg-gray-100 text-gray-700 text-sm font-bold">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-mint-400 hover:bg-mint-500 text-white text-sm font-extrabold cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>

