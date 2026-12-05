<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                {{ __('Manajemen Pengguna') }}
            </h2>
            <a href="{{ route('users.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">Tambah Pengguna</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-200 text-sm rounded-md px-4 py-3">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 text-red-800 dark:text-red-200 text-sm rounded-md px-4 py-3">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            @if (session('temporary_password'))
                <div class="bg-amber-50 dark:bg-amber-900 border border-amber-300 dark:border-amber-700 text-amber-900 dark:text-amber-100 text-sm rounded-md px-4 py-3">
                    <p class="font-semibold mb-1">Kata sandi sementara (hanya tampil sekali — salin sekarang):</p>
                    <p class="font-mono text-base tracking-wider select-all">{{ session('temporary_password') }}</p>
                    <p class="text-xs mt-1">Berikan kepada pemilik akun dan minta ia segera menggantinya lewat menu Profile → Kata Sandi.</p>
                </div>
            @endif

            <!-- Ringkasan -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4"><div class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $counts['all'] }}</div><div class="text-xs text-gray-500 dark:text-gray-400">Total pengguna</div></div>
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4"><div class="text-xl font-bold text-red-600 dark:text-red-400">{{ $counts['super_admin'] }}</div><div class="text-xs text-gray-500 dark:text-gray-400">Super Admin</div></div>
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4"><div class="text-xl font-bold text-amber-600 dark:text-amber-400">{{ $counts['admin'] }}</div><div class="text-xs text-gray-500 dark:text-gray-400">Admin</div></div>
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4"><div class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $counts['user'] }}</div><div class="text-xs text-gray-500 dark:text-gray-400">Pengguna</div></div>
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4"><div class="text-xl font-bold text-gray-500 dark:text-gray-400">{{ $counts['inactive'] }}</div><div class="text-xs text-gray-500 dark:text-gray-400">Akun nonaktif</div></div>
            </div>

            <!-- Filter -->
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-4">
                <form method="GET" action="{{ route('users.index') }}" class="flex flex-wrap gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email" class="flex-1 min-w-40 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm text-sm focus:border-teal-500 focus:ring-teal-500">
                    <select name="role" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm text-sm focus:border-teal-500 focus:ring-teal-500">
                        <option value="">Semua peran</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected(request('role') === $role->value)>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                    <select name="status" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 shadow-sm text-sm focus:border-teal-500 focus:ring-teal-500">
                        <option value="">Semua status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                    </select>
                    <button class="bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-md">Filter</button>
                    @if (request()->hasAny(['search', 'role', 'status']))
                        <a href="{{ route('users.index') }}" class="text-sm text-gray-600 dark:text-gray-300 self-center hover:underline">Reset</a>
                    @endif
                </form>
            </div>

            <!-- Daftar -->
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-left text-gray-500 dark:text-gray-400">
                                <th class="px-4 py-3 font-semibold">Pengguna</th>
                                <th class="px-4 py-3 font-semibold">Peran</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Catatan</th>
                                <th class="px-4 py-3 font-semibold">Bergabung</th>
                                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b border-gray-100 dark:border-gray-700 last:border-0">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ $user->name }} @if ($user->is(auth()->user())) <span class="text-xs text-gray-500">(Anda)</span> @endif</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $user->isSuperAdmin() ? 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200' : ($user->isAdmin() ? 'bg-amber-100 text-amber-700 dark:bg-amber-900 dark:text-amber-200' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300') }}">{{ $user->role->label() }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200' : 'bg-gray-200 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ $user->notes_count }}</td>
                                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $user->created_at->format('d M Y') }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end gap-2 flex-wrap">
                                            @can('update', $user)
                                                <a href="{{ route('users.edit', $user) }}" class="text-teal-600 dark:text-teal-400 hover:underline">Ubah</a>
                                            @endcan
                                            @can('toggleActive', $user)
                                                <form method="POST" action="{{ route('users.toggle-active', $user) }}" onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $user->name }}?')">
                                                    @csrf
                                                    <button class="text-amber-600 dark:text-amber-400 hover:underline">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                                </form>
                                            @endcan
                                            @can('resetPassword', $user)
                                                <form method="POST" action="{{ route('users.reset-password', $user) }}" onsubmit="return confirm('Reset kata sandi {{ $user->name }}? Kata sandi lama tidak bisa dipakai lagi.')">
                                                    @csrf
                                                    <button class="text-blue-600 dark:text-blue-400 hover:underline">Reset sandi</button>
                                                </form>
                                            @endcan
                                            @can('delete', $user)
                                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->name }} beserta SELURUH {{ $user->notes_count }} catatannya? Tindakan ini tidak bisa dibatalkan.')">
                                                    @csrf @method('DELETE')
                                                    <button class="text-red-600 dark:text-red-400 hover:underline">Hapus</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">Tidak ada pengguna yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3">{{ $users->links() }}</div>
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">Aturan: admin tidak boleh mengubah akun super admin; hanya super admin yang boleh memberi peran Super Admin dan menghapus akun; akun sendiri tidak bisa dinonaktifkan, dihapus, atau diturunkan perannya; super admin terakhir tidak bisa dihapus/dinonaktifkan/diturunkan.</p>
        </div>
    </div>
</x-app-layout>
