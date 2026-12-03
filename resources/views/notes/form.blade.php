<div class="space-y-4">
    <div>
        <x-input-label for="title" value="Judul" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $note->title)" required autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="category_id" value="Kategori" />
            <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                <option value="">Tanpa kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $note->category_id) === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="color" value="Warna label" />
            <div class="mt-1 flex items-center gap-2">
                <input id="color" name="color" type="color" value="{{ old('color', $note->color ?? '#0F766E') }}" class="h-10 w-14 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 cursor-pointer">
                <span class="text-xs text-gray-500 dark:text-gray-400">Warna pembeda catatan (opsional).</span>
            </div>
            <x-input-error :messages="$errors->get('color')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="content" value="Isi (Markdown)" />
        <textarea id="content" name="content" rows="14" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500" placeholder="# Judul&#10;&#10;Tulis catatan dengan Markdown. Daftar tugas:&#10;&#10;- [ ] Tugas pertama&#10;- [x] Tugas selesai&#10;&#10;**Tebal**, *miring*, `kode`, [tautan](https://contoh.id)">{{ old('content', $note->content) }}</textarea>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Mendukung Markdown dan daftar tugas (<code>- [ ]</code> / <code>- [x]</code>).</p>
        <x-input-error :messages="$errors->get('content')" class="mt-2" />
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="tags" value="Tag (pisahkan dengan koma)" />
            <x-text-input id="tags" name="tags" type="text" class="mt-1 block w-full" :value="old('tags', $note->tags->pluck('name')->implode(', '))" placeholder="contoh: sekolah, penting, ide" />
            <x-input-error :messages="$errors->get('tags')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="remind_at" value="Pengingat (opsional)" />
            <x-text-input id="remind_at" name="remind_at" type="datetime-local" class="mt-1 block w-full" :value="old('remind_at', $note->remind_at?->format('Y-m-d\TH:i'))" />
            <x-input-error :messages="$errors->get('remind_at')" class="mt-2" />
        </div>
    </div>

    <div class="flex flex-wrap gap-4">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-200">
            <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $note->is_pinned) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500"> Sematkan
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-200">
            <input type="checkbox" name="is_starred" value="1" {{ old('is_starred', $note->is_starred) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500"> Favorit
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-200">
            <input type="checkbox" name="is_archived" value="1" {{ old('is_archived', $note->is_archived) ? 'checked' : '' }} class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500"> Arsipkan
        </label>
    </div>
</div>
