<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Sampah') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($notes->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Sampah kosong.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($notes as $note)
                            <div class="flex flex-wrap items-center justify-between gap-2 py-2 border-b border-gray-100 dark:border-gray-700 last:border-0">
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-gray-100">{{ $note->title }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Dihapus {{ $note->deleted_at->diffForHumans() }}</div>
                                </div>
                                <div class="flex gap-2">
                                    <form method="POST" action="{{ route('notes.restore', $note->id) }}">@csrf <button class="text-sm bg-teal-600 hover:bg-teal-700 text-white px-3 py-1.5 rounded">Pulihkan</button></form>
                                    <form method="POST" action="{{ route('notes.force-destroy', $note->id) }}" onsubmit="return confirm('Hapus permanen? Tindakan ini tidak bisa dibatalkan.')">@csrf @method('DELETE') <button class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded">Hapus Permanen</button></form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">{{ $notes->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
