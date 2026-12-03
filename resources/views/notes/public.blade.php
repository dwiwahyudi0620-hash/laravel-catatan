<x-guest-layout>
    <div class="max-w-2xl mx-auto">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
            <div class="text-xs text-gray-500 dark:text-gray-400 mb-2">Catatan publik — Catatan Pak Wi</div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-3">{{ $note->title }}</h1>
            <div class="flex flex-wrap gap-1 mb-4">
                @if ($note->category)
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full text-white" style="background-color: {{ $note->category->color }}">{{ $note->category->name }}</span>
                @endif
                @foreach ($note->tags as $tag)
                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">#{{ $tag->name }}</span>
                @endforeach
            </div>
            <div class="markdown-body text-gray-800 dark:text-gray-100">
                {!! $note->renderedContent() !!}
            </div>
            @if ($note->attachments->isNotEmpty())
                <div class="mt-6">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Lampiran</h3>
                    <div class="grid sm:grid-cols-2 gap-3">
                        @foreach ($note->attachments as $attachment)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-md p-3">
                                @if ($attachment->isImage())
                                    <img src="{{ $attachment->displayUrl() }}" alt="{{ $attachment->original_name }}" class="w-full h-40 object-cover rounded mb-2">
                                @endif
                                <a href="{{ $attachment->displayUrl() }}" target="_blank" rel="noopener" class="text-sm text-teal-600 dark:text-teal-400 hover:underline break-all">{{ $attachment->original_name }}</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
            <div class="text-xs text-gray-400 dark:text-gray-500 mt-6">Dibagikan {{ $note->updated_at->format('d M Y H:i') }}</div>
        </div>
    </div>
</x-guest-layout>
