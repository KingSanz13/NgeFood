<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GoFood') }} — Masuk & Daftar</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-denim-900 antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-denim-900 via-denim-800 to-slate-900 px-4 py-10">
            {{-- Decorative background glow --}}
            <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-denim-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 h-80 w-80 rounded-full bg-amber-400/15 blur-3xl"></div>

            <a href="/" class="relative z-10 flex items-center gap-3 group">
                <x-application-logo class="h-12 w-12 text-denim-600 shadow-glow transition-transform duration-300 group-hover:scale-105" />
                <div>
                    <span class="block text-2xl font-extrabold tracking-tight text-white">GoFood</span>
                    <span class="block text-xs text-denim-200">Pesan cepat, nikmat seketika</span>
                </div>
            </a>

            <div class="relative z-10 mt-7 w-full rounded-3xl border border-white/15 bg-white/95 px-6 py-7 shadow-2xl backdrop-blur-xl sm:max-w-md sm:px-8">
                {{ $slot }}
            </div>

            <p class="relative z-10 mt-6 text-xs text-denim-300">
                <a href="/" class="hover:text-white transition">&larr; Kembali ke halaman utama</a>
            </p>
        </div>
    </body>
</html>
