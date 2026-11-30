<x-layouts.admin title="Link Orang Tua · {{ $session->child->displayName() }}">
    <div class="max-w-2xl mx-auto space-y-5">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-extrabold text-[#3B3540]">🔗 Link Sesi Orang Tua</h1>
            <a href="{{ route('admin.children.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali ke Daftar Anak</a>
        </div>

        <div class="rounded-3xl bg-white border border-lavender-200 p-6 shadow-xs text-center space-y-5">
            <div class="flex items-center justify-center gap-3">
                <x-child-avatar :child="$session->child" size="md" />
                <div class="text-left">
                    <h2 class="text-lg font-extrabold text-[#3B3540]">{{ $session->child->name }}</h2>
                    <p class="text-xs font-semibold text-gray-500">
                        Check-in: {{ $session->checked_in_at->translatedFormat('d M Y, H:i') }}
                        · Status: <span class="text-mint-700 font-bold">{{ $session->status->label() }}</span>
                    </p>
                </div>
            </div>

            @if ($parentUrl)
                <div class="inline-flex flex-col items-center p-5 rounded-3xl bg-cream-50 border-2 border-dashed border-lavender-300">
                    <canvas data-qr-text="{{ $parentUrl }}" class="rounded-xl"></canvas>
                    <p class="text-xs font-bold text-lavender-700 mt-3">Scan QR ini di HP orang tua</p>
                </div>

                <div class="rounded-2xl bg-cream-50 border border-peach-100 p-3 text-xs text-gray-600 break-all font-mono">
                    {{ $parentUrl }}
                </div>

                <div class="flex flex-wrap items-center justify-center gap-2.5">
                    <button type="button" data-copy-text="{{ $parentUrl }}"
                            class="px-5 py-2.5 rounded-2xl bg-lavender-400 hover:bg-lavender-500 text-white font-extrabold text-sm shadow-xs transition cursor-pointer">
                        📋 Salin Link
                    </button>

                    @foreach ($session->child->guardians as $guardian)
                        @php
                            $waText = urlencode("Halo {$guardian->name}, {$session->child->displayName()} sudah check-in di {$daycareName}. Pantau log harian, kode penjemputan, dan tagihan di link berikut:\n{$parentUrl}");
                            $waUrl = "https://wa.me/{$guardian->whatsappNumber()}?text={$waText}";
                        @endphp
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                           class="px-5 py-2.5 rounded-2xl bg-mint-400 hover:bg-mint-500 text-white font-extrabold text-sm shadow-xs transition">
                            💬 Kirim WA ({{ $guardian->relationship->label() }})
                        </a>
                    @endforeach
                </div>

                <p class="text-xs text-gray-500">
                    @if ($session->access_expires_at)
                        Link berlaku hingga {{ $session->access_expires_at->translatedFormat('d M Y, H:i') }}.
                    @else
                        Link aktif selama sesi berlangsung hingga 24 jam setelah penjemputan.
                    @endif
                </p>
            @else
                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm font-semibold text-rose-700">
                    Link untuk sesi ini sudah tidak berlaku.
                </div>
            @endif

            @if ($session->isActive())
                <div class="pt-4 border-t border-peach-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-left">
                    <div>
                        <div class="text-sm font-extrabold text-gray-800">
                            Kode Verifikasi 5 Digit
                            @if ($session->isLocked())
                                <span class="ml-1 px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-xs">Terkunci</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-500">
                            Kode hanya ditampilkan di halaman link orang tua. Buat ulang jika sesi terkunci atau diperlukan.
                        </p>
                    </div>
                    <form method="POST" action="{{ route('admin.sessions.regenerate-code', $session) }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-2xl bg-butter-200 hover:bg-butter-300 text-butter-800 text-xs font-extrabold cursor-pointer shrink-0">
                            🔄 Buat Ulang Kode
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>

