<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Ngefood') }} — Masuk & Daftar</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen bg-cream-50 px-4 py-6 sm:px-6 lg:py-10">
            <div class="mx-auto grid min-h-[calc(100vh-3rem)] max-w-5xl overflow-hidden rounded-[32px] border border-slate-900/5 bg-white shadow-[0_30px_80px_rgba(61,88,27,.12)] lg:grid-cols-[.95fr_1.05fr]">
                <div class="relative hidden overflow-hidden bg-leaf-700 p-10 text-white lg:flex lg:flex-col lg:justify-between">
                    <div class="absolute -left-24 -top-20 h-72 w-72 rounded-full bg-leaf-300/30 blur-3xl"></div>
                    <div class="absolute -bottom-24 -right-16 h-80 w-80 rounded-full bg-orange-400/20 blur-3xl"></div>
                    <a href="/" class="relative z-10 flex items-center gap-3">
                        <x-application-logo class="h-11 w-11 text-white" />
                        <span class="text-xl font-extrabold tracking-tight">NGEFOOD</span>
                    </a>
                    <div class="relative z-10">
                        <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-leaf-100">Pesan tanpa antre</p>
                        <h1 class="mt-3 text-4xl font-extrabold leading-tight">Hidangan favorit, siap datang ke pintumu.</h1>
                        <div class="mt-6 flex gap-3 text-sm text-leaf-100">
                            <span>⭐ Menu pilihan</span>
                            <span>🛵 Lacak pesanan</span>
                        </div>
                    </div>
                    <p class="relative z-10 text-xs text-leaf-100">&copy; {{ date('Y') }} Ngefood</p>
                </div>

                <div class="flex flex-col justify-center px-6 py-10 sm:px-10 lg:px-14">
                    <a href="/" class="mb-8 flex items-center gap-2 lg:hidden">
                        <x-application-logo class="h-9 w-9 text-leaf-700" />
                        <span class="font-extrabold text-slate-950">NGEFOOD</span>
                    </a>
                    {{ $slot }}
                    <a href="/" class="mt-6 text-center text-xs font-bold text-slate-400 hover:text-leaf-700">&larr; Kembali ke halaman utama</a>
                </div>
            </div>
        </div>
    </body>
</html>
