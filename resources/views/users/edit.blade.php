<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Ubah Pengguna') }} — {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-200 text-sm rounded-md px-4 py-3">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-200 text-sm rounded-md px-4 py-3">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
                    @csrf @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="100" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        @error('name') <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        @error('email') <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kata sandi baru (opsional)</label>
                            <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" placeholder="Kosongkan bila tidak diubah" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            @error('password') <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ulangi kata sandi baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        </div>
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Peran</label>
                        <select id="role" name="role" required @disabled($user->is(auth()->user())) class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm focus:border-teal-500 focus:ring-teal-500 disabled:opacity-50">
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected(old('role', $user->role->value) === $role->value)>{{ $role->label() }}</option>
                            @endforeach
                        </select>
                        @if ($user->is(auth()->user()))
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Peran akun sendiri tidak bisa diubah dari halaman ini.</p>
                        @endif
                        @error('role') <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active)) @disabled($user->is(auth()->user())) class="rounded border-gray-300 dark:border-gray-600 text-teal-600 focus:ring-teal-500 disabled:opacity-50">
                        <label for="is_active" class="text-sm text-gray-700 dark:text-gray-300">Akun aktif (bisa masuk)</label>
                    </div>
                    @if ($user->is(auth()->user()))
                        <p class="text-xs text-gray-500 dark:text-gray-400">Status akun sendiri tidak bisa diubah dari halaman ini.</p>
                    @endif

                    <div class="flex gap-2 pt-2">
                        <button class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">Simpan perubahan</button>
                        <a href="{{ route('users.index') }}" class="text-sm text-gray-600 dark:text-gray-300 self-center hover:underline">Batal</a>
                    </div>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-sm text-gray-600 dark:text-gray-300 space-y-1">
                <p><span class="font-semibold text-gray-900 dark:text-gray-100">Catatan milik akun ini:</span> {{ $notesCount }} catatan</p>
                <p><span class="font-semibold text-gray-900 dark:text-gray-100">Bergabung:</span> {{ $user->created_at->format('d M Y H:i') }}</p>
                <p><span class="font-semibold text-gray-900 dark:text-gray-100">Terakhir diubah:</span> {{ $user->updated_at->diffForHumans() }}</p>
                @can('delete', $user)
                    <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->name }} beserta SELURUH {{ $notesCount }} catatannya? Tindakan ini tidak bisa dibatalkan.')" class="pt-3">
                        @csrf @method('DELETE')
                        <button class="text-sm text-red-600 dark:text-red-400 hover:underline">Hapus akun ini beserta seluruh catatannya</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</x-app-layout>
