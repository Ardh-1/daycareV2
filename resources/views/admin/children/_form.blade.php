@props(['child' => null, 'caregivers'])

@php
    $oldGuardians = old('guardians', $child?->guardians->map(fn ($g) => [
        'name' => $g->name,
        'relationship' => $g->relationship->value,
        'phone' => $g->phone,
        'email' => $g->email,
        'address' => $g->address,
    ])->toArray() ?? [
        ['name' => '', 'relationship' => 'ibu', 'phone' => '', 'email' => '', 'address' => ''],
    ]);

    $oldPickups = old('authorized_pickups', $child?->authorizedPickups->map(fn ($p) => [
        'name' => $p->name,
        'relationship' => $p->relationship,
        'phone' => $p->phone,
    ])->toArray() ?? []);
@endphp

<div class="space-y-6">
    {{-- Bagian 1: Data Anak --}}
    <section class="rounded-3xl bg-white border border-peach-100 p-6 shadow-xs">
        <h2 class="text-base font-extrabold text-peach-800 mb-4 flex items-center gap-2">
            <span>👶</span> 1. Data Anak
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $child?->name) }}" required
                       class="w-full rounded-2xl border border-peach-200 px-4 py-2.5 text-sm focus:border-peach-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nama Panggilan</label>
                <input type="text" name="nickname" value="{{ old('nickname', $child?->nickname) }}"
                       class="w-full rounded-2xl border border-peach-200 px-4 py-2.5 text-sm focus:border-peach-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Lahir *</label>
                <input type="date" name="birth_date" value="{{ old('birth_date', $child?->birth_date?->format('Y-m-d')) }}" required
                       class="w-full rounded-2xl border border-peach-200 px-4 py-2.5 text-sm focus:border-peach-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Kelamin *</label>
                <select name="gender" required class="w-full rounded-2xl border border-peach-200 px-4 py-2.5 text-sm bg-white focus:border-peach-400 focus:outline-none">
                    <option value="L" @selected(old('gender', $child?->gender?->value) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('gender', $child?->gender?->value) === 'P')>Perempuan</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Caregiver Penanggung Jawab</label>
                <select name="caregiver_id" class="w-full rounded-2xl border border-peach-200 px-4 py-2.5 text-sm bg-white focus:border-peach-400 focus:outline-none">
                    <option value="">-- Belum ditugaskan --</option>
                    @foreach ($caregivers as $cg)
                        <option value="{{ $cg->id }}" @selected((string) old('caregiver_id', $child?->caregiver_id) === (string) $cg->id)>
                            {{ $cg->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Foto Anak (Opsional, maks. 2MB)</label>
                <input type="file" name="photo" accept="image/*"
                       class="w-full rounded-2xl border border-peach-200 px-3 py-2 text-sm file:mr-3 file:rounded-xl file:border-0 file:bg-peach-100 file:px-3 file:py-1 file:text-xs file:font-bold file:text-peach-800">
            </div>
        </div>
    </section>

    {{-- Bagian 2: Alergi & Kesehatan --}}
    <section class="rounded-3xl bg-white border border-rose-100 p-6 shadow-xs">
        <h2 class="text-base font-extrabold text-rose-800 mb-4 flex items-center gap-2">
            <span>🩺</span> 2. Alergi & Kondisi Kesehatan
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Alergi (makanan, obat, dll.)</label>
                <textarea name="allergies" rows="3" placeholder="Contoh: Alergi kacang, susu sapi..."
                          class="w-full rounded-2xl border border-rose-200 px-4 py-2.5 text-sm focus:border-rose-400 focus:outline-none">{{ old('allergies', $child?->allergies) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Medis / Kebutuhan Khusus</label>
                <textarea name="medical_notes" rows="3" placeholder="Contoh: Riwayat asma ringan, obat di tas..."
                          class="w-full rounded-2xl border border-rose-200 px-4 py-2.5 text-sm focus:border-rose-400 focus:outline-none">{{ old('medical_notes', $child?->medical_notes) }}</textarea>
            </div>
        </div>
    </section>

    {{-- Bagian 3: Orang Tua / Wali --}}
    <section class="rounded-3xl bg-white border border-mint-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-extrabold text-mint-800 flex items-center gap-2">
                <span>👨‍👩‍👧</span> 3. Data Orang Tua / Wali *
            </h2>
            <button type="button" onclick="addGuardianRow()"
                    class="px-3 py-1.5 rounded-xl bg-mint-100 hover:bg-mint-200 text-mint-800 text-xs font-bold cursor-pointer">
                ＋ Tambah Orang Tua
            </button>
        </div>

        <div id="guardians-container" class="space-y-4">
            @foreach ($oldGuardians as $index => $guardian)
                <div class="guardian-row rounded-2xl bg-mint-50/60 border border-mint-100 p-4 grid grid-cols-1 md:grid-cols-3 gap-3 relative">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama *</label>
                        <input type="text" name="guardians[{{ $index }}][name]" value="{{ $guardian['name'] ?? '' }}" required
                               class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Hubungan *</label>
                        <select name="guardians[{{ $index }}][relationship]" required class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                            <option value="ibu" @selected(($guardian['relationship'] ?? '') === 'ibu')>Ibu</option>
                            <option value="ayah" @selected(($guardian['relationship'] ?? '') === 'ayah')>Ayah</option>
                            <option value="wali" @selected(($guardian['relationship'] ?? '') === 'wali')>Wali</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">No. HP / WhatsApp *</label>
                        <input type="text" name="guardians[{{ $index }}][phone]" value="{{ $guardian['phone'] ?? '' }}" required placeholder="0812..."
                               class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Email (Opsional)</label>
                        <input type="email" name="guardians[{{ $index }}][email]" value="{{ $guardian['email'] ?? '' }}"
                               class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat (Opsional)</label>
                        <input type="text" name="guardians[{{ $index }}][address]" value="{{ $guardian['address'] ?? '' }}"
                               class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Bagian 4: Penjemput yang Diizinkan --}}
    <section class="rounded-3xl bg-white border border-sky-200 p-6 shadow-xs">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-extrabold text-sky-800 flex items-center gap-2">
                <span>🚗</span> 4. Penjemput Lain yang Diizinkan (Opsional)
            </h2>
            <button type="button" onclick="addPickupRow()"
                    class="px-3 py-1.5 rounded-xl bg-sky-100 hover:bg-sky-200 text-sky-800 text-xs font-bold cursor-pointer">
                ＋ Tambah Penjemput
            </button>
        </div>

        <div id="pickups-container" class="space-y-3">
            @foreach ($oldPickups as $index => $pickup)
                <div class="pickup-row rounded-2xl bg-sky-50/60 border border-sky-100 p-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Penjemput</label>
                        <input type="text" name="authorized_pickups[{{ $index }}][name]" value="{{ $pickup['name'] ?? '' }}"
                               class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Hubungan</label>
                        <input type="text" name="authorized_pickups[{{ $index }}][relationship]" value="{{ $pickup['relationship'] ?? '' }}" placeholder="Nenek / Tante / Sopir"
                               class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">No. HP</label>
                        <input type="text" name="authorized_pickups[{{ $index }}][phone]" value="{{ $pickup['phone'] ?? '' }}"
                               class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm">
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.children.index') }}" class="px-5 py-2.5 rounded-2xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-sm">
            Batal
        </a>
        <button type="submit" class="px-6 py-2.5 rounded-2xl bg-peach-400 hover:bg-peach-500 text-white font-extrabold text-sm shadow-sm cursor-pointer">
            💾 Simpan Data Anak
        </button>
    </div>
</div>

<script>
    let guardianIdx = {{ count($oldGuardians) }};
    let pickupIdx = {{ count($oldPickups) }};

    function addGuardianRow() {
        const container = document.getElementById('guardians-container');
        const html = `
            <div class="guardian-row rounded-2xl bg-mint-50/60 border border-mint-100 p-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama *</label>
                    <input type="text" name="guardians[${guardianIdx}][name]" required class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Hubungan *</label>
                    <select name="guardians[${guardianIdx}][relationship]" required class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                        <option value="ayah">Ayah</option>
                        <option value="ibu">Ibu</option>
                        <option value="wali">Wali</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">No. HP / WhatsApp *</label>
                    <input type="text" name="guardians[${guardianIdx}][phone]" required class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email (Opsional)</label>
                    <input type="email" name="guardians[${guardianIdx}][email]" class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2 flex items-end gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat (Opsional)</label>
                        <input type="text" name="guardians[${guardianIdx}][address]" class="w-full rounded-xl border border-mint-200 bg-white px-3 py-2 text-sm">
                    </div>
                    <button type="button" onclick="this.closest('.guardian-row').remove()" class="px-3 py-2 rounded-xl bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">Hapus</button>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        guardianIdx++;
    }

    function addPickupRow() {
        const container = document.getElementById('pickups-container');
        const html = `
            <div class="pickup-row rounded-2xl bg-sky-50/60 border border-sky-100 p-4 grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Penjemput</label>
                    <input type="text" name="authorized_pickups[${pickupIdx}][name]" class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Hubungan</label>
                    <input type="text" name="authorized_pickups[${pickupIdx}][relationship]" placeholder="Nenek / Tante" class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm">
                </div>
                <div class="flex items-end gap-2">
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-gray-700 mb-1">No. HP</label>
                        <input type="text" name="authorized_pickups[${pickupIdx}][phone]" class="w-full rounded-xl border border-sky-200 bg-white px-3 py-2 text-sm">
                    </div>
                    <button type="button" onclick="this.closest('.pickup-row').remove()" class="px-3 py-2 rounded-xl bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">Hapus</button>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        pickupIdx++;
    }
</script>

