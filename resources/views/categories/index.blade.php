<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Kategori') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-3">Kategori Baru</h3>
                <form method="POST" action="{{ route('categories.store') }}" class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="text" name="name" required maxlength="100" placeholder="Nama kategori" class="flex-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <input type="color" name="color" value="#0F766E" class="h-10 w-14 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 cursor-pointer">
                    <button class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">Tambah</button>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-3">Daftar Kategori</h3>
                @forelse ($categories as $category)
                    <div class="flex flex-wrap items-center gap-2 py-3 border-b border-gray-100 dark:border-gray-700 last:border-0">
                        <span class="inline-block w-4 h-4 rounded-full shrink-0" style="background-color: {{ $category->color }}"></span>
                        <form method="POST" action="{{ route('categories.update', $category) }}" class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $category->name }}" required maxlength="100" class="flex-1 min-w-32 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm text-sm focus:border-teal-500 focus:ring-teal-500">
                            <input type="color" name="color" value="{{ $category->color }}" class="h-9 w-12 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 cursor-pointer">
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $category->notes_count }} catatan</span>
                            <button class="text-sm bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 px-3 py-1.5 rounded">Simpan</button>
                        </form>
                        <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini? Catatan di dalamnya menjadi tanpa kategori.')">@csrf @method('DELETE') <button class="text-sm text-red-600 dark:text-red-400 hover:underline">Hapus</button></form>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
