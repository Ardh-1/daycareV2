<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · {{ $daycareName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-peach-50 via-cream-50 to-sky-50 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        {{-- Cute header card --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center p-3 rounded-3xl bg-white shadow-sm border border-peach-100 mb-3">
                <x-daycare-logo size="lg" />
            </div>
            <h1 class="text-2xl font-extrabold text-[#3B3540]">{{ $daycareName }}</h1>
            <p class="text-sm font-semibold text-gray-500 mt-1">Masuk untuk Admin & Caregiver</p>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-peach-100 p-6 sm:p-8">
            <x-flash-messages />

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1.5">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@daycare.test"
                           class="w-full rounded-2xl border border-peach-200 bg-cream-50/50 px-4 py-3 text-sm focus:border-peach-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-peach-200">
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-1.5">Kata Sandi</label>
                    <input id="password" name="password" type="password" required
                           placeholder="••••••••"
                           class="w-full rounded-2xl border border-peach-200 bg-cream-50/50 px-4 py-3 text-sm focus:border-peach-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-peach-200">
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-peach-300 text-peach-500 focus:ring-peach-300">
                    <span>Ingat saya</span>
                </label>

                <button type="submit"
                        class="w-full py-3 rounded-2xl bg-peach-400 hover:bg-peach-500 text-white font-extrabold text-sm shadow-sm transition cursor-pointer">
                    Masuk ✨
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-gray-500 mt-5">
            Orang tua tidak perlu login — cukup buka link sementara yang dibagikan Admin saat check-in. 💛
        </p>
    </div>
</body>
</html>

