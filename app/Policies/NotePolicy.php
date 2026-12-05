<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    /** Pemilik, admin, dan super admin boleh melihat catatan. */
    public function view(User $user, Note $note): bool
    {
        return $note->user_id === $user->id || $user->canViewAllNotes();
    }

    public function create(User $user): bool
    {
        return true;
    }

    /** Ubah/hapus: pemilik atau super admin. Admin hanya boleh membaca catatan orang lain. */
    public function update(User $user, Note $note): bool
    {
        return $note->user_id === $user->id || $user->isSuperAdmin();
    }

    public function delete(User $user, Note $note): bool
    {
        return $note->user_id === $user->id || $user->isSuperAdmin();
    }

    public function restore(User $user, Note $note): bool
    {
        return $note->user_id === $user->id || $user->isSuperAdmin();
    }

    public function forceDelete(User $user, Note $note): bool
    {
        return $note->user_id === $user->id || $user->isSuperAdmin();
    }
}
