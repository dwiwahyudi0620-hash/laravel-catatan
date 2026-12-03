<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-2">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight break-words">
                {{ $note->title }}
            </h2>
            <a href="{{ route('notes.edit', $note) }}" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md shrink-0">Ubah</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap gap-1 mb-4">
                    @if ($note->category)
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full text-white" style="background-color: {{ $note->category->color }}">{{ $note->category->name }}</span>
                    @endif
                    @foreach ($note->tags as $tag)
                        <a href="{{ route('notes.index', ['tag' => $tag->slug]) }}" class="text-xs px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">#{{ $tag->name }}</a>
                    @endforeach
                    @if ($note->is_pinned) <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300">📌 Disematkan</span> @endif
                    @if ($note->is_starred) <span class="text-xs px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900/50 dark:text-yellow-300">★ Favorit</span> @endif
                    @if ($note->is_archived) <span class="text-xs px-2 py-0.5 rounded-full bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300">Diarsipkan</span> @endif
                </div>

                @if ($note->remind_at)
                    <div class="mb-4 text-sm px-3 py-2 rounded {{ $note->isReminderOverdue() ? 'bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-300' : 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300' }}">
                        ⏰ Pengingat: {{ $note->remind_at->format('d M Y H:i') }}
                        @if ($note->isReminderOverdue()) (sudah lewat) @endif
                    </div>
                @endif

                <div class="markdown-body text-gray-800 dark:text-gray-100">
                    {!! $note->renderedContent() !!}
                </div>

                <div class="text-xs text-gray-400 dark:text-gray-500 mt-6">
                    Dibuat {{ $note->created_at->format('d M Y H:i') }} · Diperbarui {{ $note->updated_at->diffForHumans() }}
                </div>
            </div>

            <!-- Aksi -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-3">Aksi</h3>
                <div class="flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('notes.pin', $note) }}">@csrf <button class="text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 px-3 py-1.5 rounded">{{ $note->is_pinned ? 'Lepas Sematan' : 'Sematkan' }}</button></form>
                    <form method="POST" action="{{ route('notes.star', $note) }}">@csrf <button class="text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 px-3 py-1.5 rounded">{{ $note->is_starred ? 'Lepas Favorit' : 'Favorit' }}</button></form>
                    <form method="POST" action="{{ route('notes.archive', $note) }}">@csrf <button class="text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 px-3 py-1.5 rounded">{{ $note->is_archived ? 'Keluarkan dari Arsip' : 'Arsipkan' }}</button></form>
                    <a href="{{ route('notes.export', $note) }}" class="text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 px-3 py-1.5 rounded">Unduh Markdown</a>
                    <form method="POST" action="{{ route('notes.share', $note) }}">@csrf <button class="text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 px-3 py-1.5 rounded">Buat Tautan Publik</button></form>
                    @if ($note->share_token)
                        <form method="POST" action="{{ route('notes.share.revoke', $note) }}">@csrf @method('DELETE') <button class="text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 px-3 py-1.5 rounded">Cabut Tautan Publik</button></form>
                    @endif
                    <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Pindahkan catatan ini ke Sampah?')">@csrf @method('DELETE') <button class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded">Hapus</button></form>
                </div>
            </div>

            <!-- Lampiran -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-3">Lampiran</h3>
                @if ($note->attachments->isEmpty())
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Belum ada lampiran.</p>
                @else
                    <div class="grid sm:grid-cols-2 gap-3 mb-4">
                        @foreach ($note->attachments as $attachment)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-md p-3">
                                @if ($attachment->isImage())
                                    <img src="{{ $attachment->displayUrl() }}" alt="{{ $attachment->original_name }}" class="w-full h-40 object-cover rounded mb-2">
                                @endif
                                <a href="{{ $attachment->displayUrl() }}" target="_blank" rel="noopener" class="text-sm text-teal-600 dark:text-teal-400 hover:underline break-all">{{ $attachment->original_name }}</a>
                                <form method="POST" action="{{ route('notes.attachments.destroy', [$note, $attachment]) }}" class="mt-2" onsubmit="return confirm('Hapus lampiran ini?')">@csrf @method('DELETE') <button class="text-xs text-red-600 dark:text-red-400 hover:underline">Hapus lampiran</button></form>
                            </div>
                        @endforeach
                    </div>
                @endif
                <form method="POST" action="{{ route('notes.attachments.store', $note) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 mb-3">
                    @csrf
                    <input type="file" name="files[]" multiple class="flex-1 text-sm text-gray-700 dark:text-gray-200 file:mr-3 file:py-2 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-teal-50 file:text-teal-700 dark:file:bg-teal-900/50 dark:file:text-teal-300 hover:file:bg-teal-100">
                    <button class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">Unggah</button>
                </form>
                <form method="POST" action="{{ route('notes.attachments.url', $note) }}" class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="url" name="url" required placeholder="https://..." class="flex-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm">
                    <input type="text" name="name" placeholder="Nama tampilan (opsional)" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 text-sm">
                    <button class="bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-semibold px-4 py-2 rounded-md">Tambah URL</button>
                </form>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Unggah: gambar, PDF, dokumen (maks 10 MB per berkas, maks 5 berkas). Lampiran URL: gambar akan menampilkan pratinjau.</p>
            </div>
        </div>
    </div>
</x-app-layout>
