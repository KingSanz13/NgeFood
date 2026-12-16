<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Ngefood — Pesan Makanan Favoritmu' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased selection:bg-leaf-600 selection:text-white">
        <div class="min-h-screen bg-[#F8FAF5] pb-20 sm:pb-0 flex flex-col">
            @include('layouts.navigation')

            <x-toast />

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white/95 backdrop-blur border-b border-[#80B93F]/15 no-print">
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
                        <span class="font-bold text-denim-800">Ngefood</span>
                        <span>•</span>
                        <span>Kuliner segar diantar hangat ke pintumu.</span>
                    </div>
                    <div>&copy; {{ date('Y') }} Ngefood Culinary Platform</div>
                </div>
            </footer>
        </div>
    </body>
</html>
