<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <a href="{{ route('notes.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">+ Catatan Baru</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Statistik -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400">Total Catatan</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $total }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400">Aktif</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $active }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400">Disematkan</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $pinned }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400">Favorit</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $starred }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400">Diarsipkan</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $archived }}</div>
                </div>
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
                    <div class="text-xs text-gray-500 dark:text-gray-400">Sampah</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $trashed }}</div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Per kategori -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-4">Catatan per Kategori</h3>
                    @forelse ($perCategory as $category)
                        <a href="{{ route('notes.index', ['category' => $category->id]) }}" class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700 last:border-0">
                            <span class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-200">
                                <span class="inline-block w-3 h-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                                {{ $category->name }}
                            </span>
                            <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $category->notes_count }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada kategori. Buat kategori di halaman Kategori.</p>
                    @endforelse
                </div>

                <!-- Pengingat -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-4">Pengingat Mendatang</h3>
                    @forelse ($upcomingReminders as $note)
                        <a href="{{ route('notes.show', $note) }}" class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700 last:border-0">
                            <span class="text-sm text-gray-700 dark:text-gray-200 truncate">{{ $note->title }}</span>
                            <span class="text-xs font-semibold px-2 py-1 rounded {{ $note->isReminderOverdue() ? 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-300' }}">
                                {{ $note->remind_at->format('d M Y H:i') }}
                            </span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada pengingat. Atur pengingat di formulir catatan.</p>
                    @endforelse
                </div>
            </div>

            <!-- Catatan terbaru -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100">Catatan Terbaru</h3>
                    <a href="{{ route('notes.index') }}" class="text-sm text-teal-600 dark:text-teal-400 hover:underline">Lihat semua →</a>
                </div>
                @forelse ($recentNotes as $note)
                    <a href="{{ route('notes.show', $note) }}" class="flex items-center justify-between py-2 border-b border-gray-100 dark:border-gray-700 last:border-0">
                        <span class="text-sm text-gray-700 dark:text-gray-200 truncate">
                            @if ($note->is_pinned) 📌 @endif
                            @if ($note->is_starred) ★ @endif
                            {{ $note->title }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400 shrink-0 ms-2">{{ $note->updated_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada catatan. <a href="{{ route('notes.create') }}" class="text-teal-600 dark:text-teal-400 hover:underline">Buat catatan pertama →</a></p>
                @endforelse
            </div>
        </div>

        @if ($adminStats)
            <!-- Statistik sistem (admin & super admin) -->
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-900 dark:text-gray-100">Statistik Sistem</h3>
                        <a href="{{ route('users.index') }}" class="text-sm text-teal-600 dark:text-teal-400 hover:underline">Kelola pengguna →</a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="rounded-lg bg-gray-50 dark:bg-gray-700 p-4">
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $adminStats['totalUsers'] }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Pengguna terdaftar</div>
                        </div>
                        <div class="rounded-lg bg-gray-50 dark:bg-gray-700 p-4">
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $adminStats['totalNotesAll'] }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Total catatan semua pengguna</div>
                        </div>
                        <div class="rounded-lg bg-gray-50 dark:bg-gray-700 p-4">
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $adminStats['usersByRole']['super_admin'] ?? 0 }} / {{ $adminStats['usersByRole']['admin'] ?? 0 }} / {{ $adminStats['usersByRole']['user'] ?? 0 }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Super Admin / Admin / Pengguna</div>
                        </div>
                        <div class="rounded-lg bg-gray-50 dark:bg-gray-700 p-4">
                            <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $adminStats['inactiveUsers'] }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Akun nonaktif</div>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">Pengguna terbaru</h4>
                            @forelse ($adminStats['latestUsers'] as $u)
                                <div class="flex items-center justify-between py-1.5 border-b border-gray-100 dark:border-gray-700 last:border-0">
                                    <span class="text-sm text-gray-700 dark:text-gray-200 truncate">{{ $u->name }} <span class="text-xs text-gray-500">({{ $u->email }})</span></span>
                                    <span class="text-xs px-2 py-0.5 rounded-full {{ $u->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">Belum ada pengguna.</p>
                            @endforelse
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-2">Pemilik catatan terbanyak</h4>
                            @forelse ($adminStats['topOwners'] as $u)
                                <div class="flex items-center justify-between py-1.5 border-b border-gray-100 dark:border-gray-700 last:border-0">
                                    <span class="text-sm text-gray-700 dark:text-gray-200 truncate">{{ $u->name }}</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $u->notes_count }} catatan</span>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">Belum ada catatan.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
