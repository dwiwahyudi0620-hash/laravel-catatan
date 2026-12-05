<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    /** Siapa yang boleh membuka halaman manajemen pengguna. */
    public function viewAny(User $actor): bool
    {
        return $actor->canManageUsers();
    }

    public function view(User $actor, User $target): bool
    {
        return $actor->canManageUsers() && $this->canTouch($actor, $target);
    }

    public function create(User $actor): bool
    {
        return $actor->canManageUsers();
    }

    /** Aturan pemberian peran: hanya super admin yang boleh memberi peran super_admin. */
    public function assignRole(User $actor, UserRole $role): bool
    {
        if ($role === UserRole::SuperAdmin) {
            return $actor->isSuperAdmin();
        }

        return $actor->canManageUsers();
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->canManageUsers() && $this->canTouch($actor, $target);
    }

    /** Hapus akun hanya boleh dilakukan super admin, bukan diri sendiri. */
    public function delete(User $actor, User $target): bool
    {
        if (! $actor->isSuperAdmin()) {
            return false;
        }

        if ($actor->is($target)) {
            return false;
        }

        // Jangan sampai super admin terakhir terhapus.
        if ($target->isSuperAdmin() && User::where('role', UserRole::SuperAdmin)->count() <= 1) {
            return false;
        }

        return true;
    }

    public function toggleActive(User $actor, User $target): bool
    {
        if ($actor->is($target)) {
            return false;
        }

        // Jangan sampai super admin aktif terakhir dinonaktifkan.
        if ($target->isSuperAdmin() && $target->is_active
            && User::where('role', UserRole::SuperAdmin)->where('is_active', true)->count() <= 1) {
            return false;
        }

        return $actor->canManageUsers() && $this->canTouch($actor, $target);
    }

    public function resetPassword(User $actor, User $target): bool
    {
        if ($actor->is($target)) {
            return false;
        }

        return $actor->canManageUsers() && $this->canTouch($actor, $target);
    }

    /**
     * Admin tidak boleh menyentuh akun super admin; super admin boleh
     * menyentuh siapa saja (kecuali dirinya sendiri untuk aksi destruktif,
     * yang sudah dijaga di masing-masing method).
     */
    protected function canTouch(User $actor, User $target): bool
    {
        if ($target->isSuperAdmin() && ! $actor->isSuperAdmin()) {
            return false;
        }

        return true;
    }
}
