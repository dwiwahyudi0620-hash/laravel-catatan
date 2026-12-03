<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Token API') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Buat Token Baru</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Token dipakai untuk mengakses API dari luar (misalnya asisten AI) dengan header <code>Authorization: Bearer &lt;token&gt;</code>. Lihat README untuk contoh curl.</p>
                <form method="POST" action="{{ route('api-tokens.store') }}" class="flex flex-col sm:flex-row gap-2">
                    @csrf
                    <input type="text" name="name" required maxlength="100" placeholder="Nama token, contoh: Asisten Muse" class="flex-1 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                    <button class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">Buat Token</button>
                </form>
                @if (session('plain_token'))
                    <div class="mt-4 bg-amber-50 dark:bg-amber-900/30 border border-amber-200 dark:border-amber-700 rounded-md p-4">
                        <div class="text-sm font-semibold text-amber-800 dark:text-amber-200 mb-1">Salin token ini sekarang — hanya ditampilkan sekali:</div>
                        <code class="block break-all text-sm bg-white dark:bg-gray-900 border border-amber-200 dark:border-amber-700 rounded px-3 py-2 text-gray-900 dark:text-gray-100">{{ session('plain_token') }}</code>
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-3">Token Aktif</h3>
                @forelse ($tokens as $token)
                    <div class="flex flex-wrap items-center justify-between gap-2 py-3 border-b border-gray-100 dark:border-gray-700 last:border-0">
                        <div>
                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $token->name }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Dibuat {{ $token->created_at->format('d M Y H:i') }} @if ($token->last_used_at) · Terakhir dipakai {{ $token->last_used_at->diffForHumans() }} @endif</div>
                        </div>
                        <form method="POST" action="{{ route('api-tokens.destroy', $token->id) }}" onsubmit="return confirm('Cabut token ini?')">@csrf @method('DELETE') <button class="text-sm text-red-600 dark:text-red-400 hover:underline">Cabut</button></form>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada token.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
