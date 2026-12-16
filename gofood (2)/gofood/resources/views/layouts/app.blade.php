<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'GoFood — Pesan Makanan Favoritmu' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-denim-900 antialiased selection:bg-denim-600 selection:text-white">
        <div class="min-h-screen bg-gradient-to-b from-denim-50 via-slate-50 to-white pb-20 sm:pb-0 flex flex-col">
            @include('layouts.navigation')

            <x-toast />

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/80 backdrop-blur-md border-b border-denim-100/80 no-print">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="hidden sm:block border-t border-denim-100 bg-white/70 py-6 mt-12 no-print">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-denim-800">GoFood</span>
                        <span>•</span>
                        <span>Kuliner segar diantar hangat ke pintumu.</span>
                    </div>
                    <div>&copy; {{ date('Y') }} GoFood Culinary Platform</div>
                </div>
            </footer>
        </div>
    </body>
</html>
