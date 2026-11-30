@if (session('success'))
    <div class="mb-4 rounded-2xl bg-mint-100 border border-mint-300 px-4 py-3 text-sm font-semibold text-mint-800 flex items-center gap-2.5 shadow-xs">
        <span class="text-lg">✨</span>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded-2xl bg-rose-100 border border-rose-300 px-4 py-3 text-sm font-semibold text-rose-800 flex items-center gap-2.5 shadow-xs">
        <span class="text-lg">⚠️</span>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 shadow-xs">
        <p class="font-bold mb-1">Periksa kembali input Anda:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

