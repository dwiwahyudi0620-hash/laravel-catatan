<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Catatan') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('notes.export-all') }}" class="bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold px-3 py-2 rounded-md">Ekspor JSON</a>
                <a href="{{ route('notes.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">+ Baru</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <!-- Status tabs -->
            <div class="flex flex-wrap gap-2">
                @foreach (['active' => 'Aktif', 'pinned' => 'Disematkan', 'starred' => 'Favorit', 'archived' => 'Diarsipkan', 'trashed' => 'Sampah'] as $key => $label)
                    <a href="{{ route('notes.index', ['status' => $key]) }}"
                       class="text-sm px-3 py-1.5 rounded-full border {{ $status === $key ? 'bg-teal-600 text-white border-teal-600' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 border-gray-300 dark:border-gray-600' }}">
                        {{ $label }} ({{ $counts[$key] }})
                    </a>
                @endforeach
            </div>

            <!-- Search & filters -->
            <form method="GET" action="{{ route('notes.index') }}" class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4 flex flex-col md:flex-row gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul atau isi catatan..."
                       class="flex-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                @if ($owners->isNotEmpty())
                    <select name="owner" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        <option value="">Semua pemilik</option>
                        @foreach ($owners as $owner)
                            <option value="{{ $owner->id }}" {{ (string) request('owner') === (string) $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                        @endforeach
                    </select>
                @endif
                <select name="category" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                <select name="tag" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="">Semua tag</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->slug }}" {{ request('tag') === $tag->slug ? 'selected' : '' }}>{{ $tag->name }}</option>
                    @endforeach
                </select>
                <select name="sort" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Terlama</option>
                    <option value="title" {{ $sort === 'title' ? 'selected' : '' }}>Judul (A–Z)</option>
                    <option value="reminder" {{ $sort === 'reminder' ? 'selected' : '' }}>Pengingat</option>
                </select>
                <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">Cari</button>
            </form>

            <!-- Notes grid -->
            @if ($notes->isEmpty())
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-8 text-center text-gray-500 dark:text-gray-400">
                    Tidak ada catatan pada tampilan ini.
                    <a href="{{ route('notes.create') }}" class="text-teal-600 dark:text-teal-400 hover:underline">Buat catatan baru →</a>
                </div>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($notes as $note)
                        <article class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4 border-l-4 flex flex-col" style="border-left-color: {{ $note->color ?? ($note->category->color ?? '#0F766E') }}">
                            <a href="{{ route('notes.show', $note) }}" class="font-semibold text-gray-900 dark:text-gray-100 hover:text-teal-600 dark:hover:text-teal-400">
                                @if ($note->is_pinned) 📌 @endif
                                @if ($note->is_starred) ★ @endif
                                {{ $note->title }}
                            </a>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1 flex-1">{{ \Illuminate\Support\Str::limit(strip_tags($note->content ?? ''), 160) }}</p>
                            <div class="flex flex-wrap gap-1 mt-3">
                                @if ($note->category)
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full text-white" style="background-color: {{ $note->category->color }}">{{ $note->category->name }}</span>
                                @endif
                                @foreach ($note->tags as $tag)
                                    <a href="{{ route('notes.index', ['tag' => $tag->slug]) }}" class="text-[11px] px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">#{{ $tag->name }}</a>
                                @endforeach
                                @if ($note->remind_at)
                                    <span class="text-[11px] px-2 py-0.5 rounded-full {{ $note->isReminderOverdue() ? 'bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-300' }}">⏰ {{ $note->remind_at->format('d M Y H:i') }}</span>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400 dark:text-gray-500 mt-3">{{ $note->updated_at->diffForHumans() }}@if ($owners->isNotEmpty() && $note->user) · {{ $note->user->name }} @endif</div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-4">{{ $notes->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
