@props(['title' => 'Daycare', 'subtitle' => null, 'backUrl' => null, 'showLogout' => false, 'noindex' => false, 'realtimeChannel' => null, 'realtimeType' => 'private'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <title>{{ $title }} · {{ \App\Models\Setting::getValue('daycare_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-50 text-[#3B3540] antialiased"
      @if ($realtimeChannel)
          data-realtime-channel="{{ $realtimeChannel }}"
          data-realtime-type="{{ $realtimeType }}"
      @endif>
    <div class="max-w-lg mx-auto min-h-screen flex flex-col bg-cream-50">
        {{-- Mobile Pastel Header --}}
        <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-peach-100 px-4 py-3">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    @if ($backUrl)
                        <a href="{{ $backUrl }}" class="w-9 h-9 rounded-xl bg-cream-100 hover:bg-peach-100 flex items-center justify-center text-gray-700 font-bold shrink-0">
                            ←
                        </a>
                    @else
                        <x-daycare-logo size="sm" />
                    @endif
                    <div class="min-w-0">
                        <h1 class="text-base font-extrabold text-[#3B3540] truncate">{{ $title }}</h1>
                        @if ($subtitle)
                            <p class="text-xs font-semibold text-peach-600 truncate">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if ($realtimeChannel)
                        <span data-realtime-badge class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-cream-100 text-gray-500 border border-cream-200">○ Offline</span>
                    @endif
                    @if ($showLogout)
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-4 pb-24">
            <x-flash-messages />
            {{ $slot }}
        </main>
    </div>
</body>
</html>
