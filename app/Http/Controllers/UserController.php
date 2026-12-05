<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $query = User::withCount('notes')->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        if ($request->filled('role') && in_array($request->query('role'), UserRole::values(), true)) {
            $query->where('role', $request->query('role'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->query('status') === 'active');
        }

        return view('users.index', [
            'users' => $query->paginate(15)->withQueryString(),
            'counts' => [
                'all' => User::count(),
                'super_admin' => User::where('role', UserRole::SuperAdmin)->count(),
                'admin' => User::where('role', UserRole::Admin)->count(),
                'user' => User::where('role', UserRole::User)->count(),
                'inactive' => User::where('is_active', false)->count(),
            ],
            'roles' => UserRole::cases(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('users.create', [
            'roles' => $this->assignableRoles(auth()->user()),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $this->validateUser($request);

        // role & is_active sengaja TIDAK masuk $fillable, jadi diisi eksplisit.
        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);
        $user->role = $data['role'];
        $user->is_active = $data['is_active'] ?? true;
        $user->save();

        return redirect()->route('users.index')
            ->with('status', "Akun {$user->name} ({$user->email}) berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        return view('users.edit', [
            'user' => $user,
            'roles' => $this->assignableRoles(auth()->user()),
            'notesCount' => $user->notes()->count(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $this->validateUser($request, $user);

        // Peran & status akun sendiri tidak boleh diubah dari halaman ini.
        if ($request->user()->is($user)) {
            unset($data['role'], $data['is_active']);
        }

        // Jangan sampai super admin terakhir kehilangan perannya.
        if (isset($data['role']) && $user->isSuperAdmin() && $data['role'] !== UserRole::SuperAdmin->value
            && User::where('role', UserRole::SuperAdmin)->count() <= 1) {
            return back()->withErrors(['role' => 'Tidak bisa menurunkan peran super admin terakhir.']);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (isset($data['role'])) {
            $user->role = $data['role'];
        }
        if (isset($data['is_active'])) {
            $user->is_active = $data['is_active'];
        }
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return redirect()->route('users.index')
            ->with('status', "Akun {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $name = $user->name;
        $user->delete();

        return redirect()->route('users.index')
            ->with('status', "Akun {$name} beserta seluruh catatannya berhasil dihapus.");
    }

    /** Aktifkan / nonaktifkan akun tanpa menghapusnya. */
    public function toggleActive(User $user): RedirectResponse
    {
        $this->authorize('toggleActive', $user);

        $user->is_active = ! $user->is_active;
        $user->save();

        $state = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('status', "Akun {$user->name} berhasil {$state}.");
    }

    /** Buat kata sandi sementara baru dan tampilkan sekali saja ke admin. */
    public function resetPassword(User $user): RedirectResponse
    {
        $this->authorize('resetPassword', $user);

        $temporary = Str::password(12, letters: true, numbers: true, symbols: false);
        $user->password = Hash::make($temporary);
        $user->save();

        return back()->with('temporary_password', $temporary)
            ->with('status', "Kata sandi {$user->name} berhasil direset. Berikan kata sandi sementara ini kepadanya dan minta segera diganti.");
    }

    /**
     * Peran yang boleh diberikan oleh pengguna yang sedang login.
     * Admin biasa tidak boleh membuat/menetapkan super admin.
     *
     * @return array<int, UserRole>
     */
    protected function assignableRoles(User $actor): array
    {
        return $actor->isSuperAdmin()
            ? UserRole::cases()
            : [UserRole::Admin, UserRole::User];
    }

    /** @return array<string, mixed> */
    protected function validateUser(Request $request, ?User $user = null): array
    {
        $actor = $request->user();

        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user?->id)],
            'role' => ['required', 'string', Rule::in(UserRole::values())],
            'is_active' => ['sometimes', 'boolean'],
        ];

        if ($user === null) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        } else {
            $rules['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
        }

        $data = $request->validate($rules);

        // Peran super_admin hanya boleh diberikan oleh super admin.
        if (! $this->authorizeRoleAssignment($actor, UserRole::from($data['role']))) {
            abort(403, 'Hanya super admin yang boleh menetapkan peran Super Admin.');
        }

        return $data;
    }

    protected function authorizeRoleAssignment(User $actor, UserRole $role): bool
    {
        return $actor->can('assignRole', [User::class, $role]);
    }
}
