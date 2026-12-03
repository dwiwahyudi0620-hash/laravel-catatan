<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ auth()->check() && auth()->user()->isDarkMode() ? 'dark' : '' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0F766E">
        <meta name="description" content="Catatan Pak Wi — aplikasi catatan pribadi: Markdown, kategori, pengingat, lampiran, dan PWA.">
        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="icon" type="image/svg+xml" href="/icons/favicon.svg">
        <link rel="apple-touch-icon" href="/icons/icon-192.png">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Catatan Pak Wi">

        <title>{{ config('app.name', 'Catatan Pak Wi') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function () {
                    navigator.serviceWorker.register('/sw.js').catch(function () {});
                });
            }
            function copyShareUrl(btn) {
                var input = document.getElementById('share-url-input');
                if (!input) return;
                input.select();
                if (navigator.clipboard) {
                    navigator.clipboard.writeText(input.value).then(function () {
                        btn.textContent = 'Disalin!';
                    });
                } else {
                    document.execCommand('copy');
                    btn.textContent = 'Disalin!';
                }
            }
        </script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900 pb-16 sm:pb-0">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white dark:bg-gray-800 shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @if (session('status'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                        <div class="bg-teal-50 dark:bg-teal-900/40 border border-teal-200 dark:border-teal-700 text-teal-800 dark:text-teal-200 px-4 py-3 rounded-md text-sm">
                            {{ session('status') }}
                        </div>
                    </div>
                @endif
                @if (session('share_url'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 px-4 py-3 rounded-md text-sm flex flex-col sm:flex-row gap-2 sm:items-center">
                            <span class="text-gray-700 dark:text-gray-200 font-medium shrink-0">Tautan publik:</span>
                            <input id="share-url-input" type="text" readonly value="{{ session('share_url') }}" class="flex-1 min-w-0 rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-xs px-2 py-1" onclick="this.select()">
                            <button type="button" onclick="copyShareUrl(this)" class="shrink-0 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold px-3 py-1.5 rounded">Salin</button>
                        </div>
                    </div>
                @endif
                {{ $slot }}
            </main>

            @auth
            <nav class="sm:hidden fixed bottom-0 inset-x-0 z-40 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                <div class="grid grid-cols-5 text-center">
                    <a href="{{ route('dashboard') }}" class="py-2 {{ request()->routeIs('dashboard') ? 'text-teal-600 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400' }}">
                        <span class="block text-lg leading-none">⌂</span>
                        <span class="text-[11px]">Beranda</span>
                    </a>
                    <a href="{{ route('notes.index') }}" class="py-2 {{ request()->routeIs('notes.*') ? 'text-teal-600 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400' }}">
                        <span class="block text-lg leading-none">☰</span>
                        <span class="text-[11px]">Catatan</span>
                    </a>
                    <a href="{{ route('notes.create') }}" class="py-2 text-teal-600 dark:text-teal-400">
                        <span class="block text-xl leading-none font-bold">＋</span>
                        <span class="text-[11px]">Baru</span>
                    </a>
                    <a href="{{ route('categories.index') }}" class="py-2 {{ request()->routeIs('categories.*') ? 'text-teal-600 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400' }}">
                        <span class="block text-lg leading-none">▦</span>
                        <span class="text-[11px]">Kategori</span>
                    </a>
                    <a href="{{ route('notes.trash') }}" class="py-2 {{ request()->routeIs('notes.trash') ? 'text-teal-600 dark:text-teal-400' : 'text-gray-500 dark:text-gray-400' }}">
                        <span class="block text-lg leading-none">🗑</span>
                        <span class="text-[11px]">Sampah</span>
                    </a>
                </div>
            </nav>
            @endauth
        </div>
    </body>
</html>
