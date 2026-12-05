<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $total = $user->notes()->count();
        $active = $user->notes()->where('is_archived', false)->count();
        $pinned = $user->notes()->where('is_pinned', true)->where('is_archived', false)->count();
        $archived = $user->notes()->where('is_archived', true)->count();
        $starred = $user->notes()->where('is_starred', true)->count();
        $trashed = $user->notes()->onlyTrashed()->count();

        $perCategory = $user->categories()->withCount([
            'notes' => fn ($q) => $q->where('is_archived', false),
        ])->orderBy('name')->get();

        $upcomingReminders = $user->notes()
            ->where('is_archived', false)
            ->whereNotNull('remind_at')
            ->where('remind_at', '>=', now()->subDay())
            ->orderBy('remind_at')
            ->limit(10)
            ->get();

        $recentNotes = $user->notes()
            ->with(['category', 'tags'])
            ->orderBy('is_pinned', 'desc')
            ->orderBy('updated_at', 'desc')
            ->limit(8)
            ->get();

        // Statistik sistem hanya untuk admin & super admin.
        $adminStats = null;
        if ($user->canManageUsers()) {
            $adminStats = [
                'totalUsers' => User::count(),
                'usersByRole' => User::selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role')->all(),
                'inactiveUsers' => User::where('is_active', false)->count(),
                'totalNotesAll' => Note::count(),
                'latestUsers' => User::orderBy('created_at', 'desc')->limit(5)->get(['id', 'name', 'email', 'role', 'is_active', 'created_at']),
                'topOwners' => User::withCount('notes')->orderBy('notes_count', 'desc')->limit(5)->get(['id', 'name', 'email']),
            ];
        }

        return view('dashboard', compact(
            'total', 'active', 'pinned', 'archived', 'starred', 'trashed',
            'perCategory', 'upcomingReminders', 'recentNotes', 'adminStats'
        ));
    }
}
