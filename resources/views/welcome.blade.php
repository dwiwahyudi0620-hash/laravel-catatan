<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Catatan Pak Wi</title>
        <meta name="description" content="Catatan pribadi Dwi Wahyudi, guru Informatika SMAN 2 Kota Mojokerto — referensi, materi ajar, refleksi, dan catatan harian yang mudah dicari.">
        <meta name="theme-color" content="#0F766E">
        <meta name="mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <meta name="apple-mobile-web-app-title" content="Catatan Pak Wi">
        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="icon" type="image/svg+xml" href="/icons/favicon.svg">
        <link rel="apple-touch-icon" href="/icons/icon-192.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-white dark:bg-gray-900 dark:text-gray-100">
        <!-- Header -->
        <header class="border-b border-gray-200 dark:border-gray-800">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-10" />
                    <span class="font-bold text-lg leading-tight">Catatan Pak Wi</span>
                </a>
                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-teal-700 hover:bg-teal-800 text-white text-sm font-semibold rounded-lg transition">
                    Masuk
                </a>
            </div>
        </header>

        <main>
            <!-- Hero -->
            <section class="max-w-5xl mx-auto px-4 sm:px-6 pt-14 pb-10 sm:pt-20 sm:pb-14 text-center">
                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight">Catatan Pak Wi</h1>
                <p class="mt-4 text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                    Catatan pribadi seorang guru — tempat menyimpan referensi, materi ajar,
                    refleksi, dan catatan harian, agar mudah dicari dan dibaca kapan saja.
                </p>
                <div class="mt-8">
                    <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-teal-700 hover:bg-teal-800 text-white font-semibold rounded-lg transition">
                        Masuk ke Catatan
                    </a>
                </div>
                <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">
                    Aplikasi pribadi — masuk untuk membaca dan mengelola catatan.
                </p>
            </section>

            <!-- Statistik -->
            <section class="max-w-5xl mx-auto px-4 sm:px-6 pb-12">
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 px-6 py-6 text-center">
                        <div class="text-4xl font-extrabold text-teal-700 dark:text-teal-400">{{ number_format($totalNotes ?? 0) }}</div>
                        <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Total Catatan</div>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50 px-6 py-6 text-center">
                        <div class="text-4xl font-extrabold text-teal-700 dark:text-teal-400">{{ count($categories ?? []) }}</div>
                        <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">Kategori</div>
                    </div>
                </div>
            </section>

            <!-- Kategori Catatan -->
            <section class="max-w-5xl mx-auto px-4 sm:px-6 pb-12">
                <h2 class="text-2xl font-bold">Kategori Catatan</h2>
                <p class="mt-1 text-gray-600 dark:text-gray-300">Catatan tersusun rapi menurut topik.</p>
                <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @forelse ($categories ?? [] as $category)
                        <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-3 h-3 rounded-full shrink-0" style="background-color: {{ $category->color ?? '#0F766E' }}"></span>
                                <span class="font-semibold">{{ ucfirst($category->name) }}</span>
                            </div>
                            <div class="mt-2 text-sm text-gray-600 dark:text-gray-300">{{ number_format($category->notes_count) }} catatan</div>
                        </div>
                    @empty
                        <p class="text-gray-600 dark:text-gray-300 col-span-full">Belum ada kategori.</p>
                    @endforelse
                </div>
            </section>

            <!-- Fitur -->
            <section class="max-w-5xl mx-auto px-4 sm:px-6 pb-16">
                <h2 class="text-2xl font-bold">Fitur</h2>
                <p class="mt-1 text-gray-600 dark:text-gray-300">Semua yang dibutuhkan untuk mencatat dengan nyaman.</p>
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                        <svg class="w-6 h-6 text-teal-700 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" /></svg>
                        <div class="mt-3 font-semibold">Markdown</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Tulis catatan dengan format Markdown yang rapi.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                        <svg class="w-6 h-6 text-teal-700 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                        <div class="mt-3 font-semibold">Pencarian Cepat</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Temukan catatan dalam hitungan detik.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                        <svg class="w-6 h-6 text-teal-700 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" /></svg>
                        <div class="mt-3 font-semibold">Pin, Bintang &amp; Arsip</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Tandai catatan penting, simpan favorit, arsipkan yang sudah selesai.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                        <svg class="w-6 h-6 text-teal-700 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" /></svg>
                        <div class="mt-3 font-semibold">Mode Gelap</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Nyaman dibaca siang dan malam.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                        <svg class="w-6 h-6 text-teal-700 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
                        <div class="mt-3 font-semibold">PWA &amp; Offline</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Pasang di ponsel dan tetap bisa dibaca tanpa internet.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                        <svg class="w-6 h-6 text-teal-700 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                        <div class="mt-3 font-semibold">Ekspor .md / JSON</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Unduh catatan sebagai Markdown atau JSON.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                        <svg class="w-6 h-6 text-teal-700 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" /></svg>
                        <div class="mt-3 font-semibold">Impor CSV</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Pindahkan catatan lama dari spreadsheet.</p>
                    </div>
                    <div class="rounded-xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-800/50 px-5 py-4">
                        <svg class="w-6 h-6 text-teal-700 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" /></svg>
                        <div class="mt-3 font-semibold">Pengingat &amp; Lampiran</div>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Pasang pengingat dan lampirkan berkas pada catatan.</p>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-gray-200 dark:border-gray-800">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 text-center text-sm text-gray-500 dark:text-gray-400">
                Catatan Pak Wi &mdash; Dwi Wahyudi, SMAN 2 Kota Mojokerto
            </div>
        </footer>
    </body>
</html>
