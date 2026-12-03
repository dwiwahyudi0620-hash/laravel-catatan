<?php

namespace App\Http\Controllers;

use App\Models\Note;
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

        return view('dashboard', compact(
            'total', 'active', 'pinned', 'archived', 'starred', 'trashed',
            'perCategory', 'upcomingReminders', 'recentNotes'
        ));
    }
}
