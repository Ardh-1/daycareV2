<x-layouts.admin title="Catatan · {{ $child->displayName() }}">
    <div class="max-w-3xl mx-auto space-y-5">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <x-child-avatar :child="$child" size="sm" />
                <div>
                    <h1 class="text-xl font-extrabold text-[#3B3540]">Catatan Orang Tua · {{ $child->displayName() }}</h1>
                    <p class="text-xs text-gray-500">Percakapan khusus antara Orang Tua dan Admin</p>
                </div>
            </div>
            <a href="{{ route('admin.children.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali</a>
        </div>

        <div class="rounded-3xl bg-white border border-peach-100 p-5 shadow-xs space-y-4">
            <div data-realtime-sync="admin-child-notes">
            @if ($notes->isEmpty())
                <div class="py-8 text-center text-gray-500 text-sm">
                    <div class="text-3xl mb-2">💬</div>
                    Belum ada catatan untuk Admin dari orang tua {{ $child->displayName() }}.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($notes as $note)
                        @php $isAdmin = $note->sender_type === \App\Enums\NoteSenderType::Admin; @endphp
                        <div class="flex {{ $isAdmin ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[80%] rounded-2xl px-4 py-3 text-sm {{ $isAdmin ? 'bg-peach-100 text-peach-900' : 'bg-cream-100 text-gray-800 border border-cream-200' }}">
                                <div class="text-[11px] font-extrabold mb-1 {{ $isAdmin ? 'text-peach-700' : 'text-gray-500' }}">
                                    {{ $note->senderName() }} · {{ $note->created_at->format('d/m H:i') }}
                                </div>
                                <p class="whitespace-pre-line">{{ $note->body }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            </div>

            @if ($latestSession)
                <form method="POST" action="{{ route('admin.children.notes.store', $child) }}" class="pt-4 border-t border-peach-100 flex gap-2">
                    @csrf
                    <input type="text" name="body" required placeholder="Tulis balasan untuk orang tua..."
                           class="flex-1 rounded-2xl border border-peach-200 px-4 py-2.5 text-sm focus:border-peach-400 focus:outline-none">
                    <button type="submit" class="px-5 py-2.5 rounded-2xl bg-peach-400 hover:bg-peach-500 text-white font-extrabold text-sm cursor-pointer">
                        Kirim
                    </button>
                </form>
            @else
                <p class="text-xs text-gray-500 pt-3 border-t border-peach-100">Anak belum memiliki sesi penitipan untuk mengirim catatan.</p>
            @endif
        </div>
    </div>
</x-layouts.admin>

