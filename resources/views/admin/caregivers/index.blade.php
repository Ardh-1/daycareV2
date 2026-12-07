<x-layouts.admin title="Daftar Caregiver">
    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold text-[#3B3540]">🧸 Daftar Caregiver</h1>
                <p class="text-sm text-gray-500">Kelola akun caregiver dan penugasan anak.</p>
            </div>
            <a href="{{ route('admin.caregivers.create') }}"
               class="px-5 py-2.5 rounded-2xl bg-mint-400 hover:bg-mint-500 text-white font-extrabold text-sm shadow-sm">
                ＋ Tambah Caregiver
            </a>
        </div>

        @if ($caregivers->isEmpty())
            <div class="rounded-3xl bg-white border border-mint-200 p-10 text-center">
                <div class="text-4xl mb-2">🧸</div>
                <p class="font-bold text-gray-700">Belum ada caregiver terdaftar.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($caregivers as $cg)
                    <div class="rounded-3xl bg-white border border-mint-200 p-5 shadow-xs space-y-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="text-lg font-extrabold text-[#3B3540]">{{ $cg->name }}</h2>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $cg->is_active ? 'bg-mint-100 text-mint-800' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $cg->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">✉️ {{ $cg->email }} @if($cg->phone) · 📞 {{ $cg->phone }} @endif</p>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-1.5">
                                <a href="{{ route('admin.caregivers.edit', $cg) }}" class="px-3 py-1.5 rounded-xl bg-peach-50 hover:bg-peach-100 text-peach-800 text-xs font-bold">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.caregivers.toggle-active', $cg) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl {{ $cg->is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-800' : 'bg-mint-100 hover:bg-mint-200 text-mint-800' }} text-xs font-bold cursor-pointer">
                                        {{ $cg->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.caregivers.destroy', $cg) }}"
                                      onsubmit="return confirm({{ \Illuminate\Support\Js::from("Hapus permanen akun caregiver {$cg->name}? Anak yang ditugaskan akan dilepas penugasannya.") }})">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Penugasan Anak --}}
                        <form method="POST" action="{{ route('admin.caregivers.assign', $cg) }}" class="pt-3 border-t border-mint-100 space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="text-xs font-extrabold text-mint-800">
                                Anak yang Ditugaskan ({{ $cg->assignedChildren->count() }})
                            </div>

                            @if ($allChildren->isEmpty())
                                <p class="text-xs text-gray-400">Belum ada anak aktif.</p>
                            @else
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($allChildren as $child)
                                        @php $assignedHere = $child->caregiver_id === $cg->id; @endphp
                                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border cursor-pointer transition {{ $assignedHere ? 'bg-mint-100 border-mint-300 text-mint-900' : 'bg-cream-50 border-peach-100 text-gray-600 hover:bg-cream-100' }}">
                                            <input type="checkbox" name="child_ids[]" value="{{ $child->id }}" @checked($assignedHere)
                                                   class="rounded border-mint-400 text-mint-500 focus:ring-mint-300">
                                            <span>{{ $child->displayName() }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <button type="submit" class="px-4 py-1.5 rounded-xl bg-mint-400 hover:bg-mint-500 text-white text-xs font-extrabold cursor-pointer">
                                    Simpan Penugasan
                                </button>
                            @endif
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.admin>

