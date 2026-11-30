<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin' }} · {{ \App\Models\Setting::getValue('daycare_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-50 text-[#3B3540] antialiased"
      data-realtime-channel="admin.dashboard"
      data-realtime-type="private">
    @php
        $daycareName = \App\Models\Setting::getValue('daycare_name');
    @endphp

    {{-- Top Pastel Navbar (no sidebar) --}}
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-peach-100 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3 py-3">
                <a href="{{ route('admin.children.index') }}" class="flex items-center gap-2.5 group">
                    <x-daycare-logo size="md" class="transition-transform group-hover:scale-105" />
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-lg font-extrabold tracking-tight text-[#3B3540] leading-tight">{{ $daycareName }}</span>
                            <span data-realtime-badge class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-cream-100 text-gray-500 border border-cream-200">○ Offline</span>
                        </div>
                        <div class="text-xs font-semibold text-peach-600">Panel Admin</div>
                    </div>
                </a>

                <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <a href="{{ route('admin.children.index') }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.children.*') || request()->routeIs('admin.sessions.*') ? 'bg-peach-100 text-peach-800 shadow-xs' : 'text-gray-600 hover:bg-cream-100' }}">
                        👶 Daftar Anak
                    </a>
                    <a href="{{ route('admin.caregivers.index') }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.caregivers.*') ? 'bg-mint-100 text-mint-800 shadow-xs' : 'text-gray-600 hover:bg-cream-100' }}">
                        🧸 Caregiver
                    </a>
                    <a href="{{ route('admin.invoices.index') }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.invoices.*') ? 'bg-sky-100 text-sky-800 shadow-xs' : 'text-gray-600 hover:bg-cream-100' }}">
                        🧾 Tagihan
                    </a>
                    <a href="{{ route('admin.settings.edit') }}"
                       class="px-3.5 py-2 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.settings.*') ? 'bg-lavender-100 text-lavender-800 shadow-xs' : 'text-gray-600 hover:bg-cream-100' }}">
                        ⚙️ Pengaturan
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3.5 py-2 rounded-xl text-sm font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </nav>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <x-flash-messages />
        {{ $slot }}
    </main>
</body>
</html>
