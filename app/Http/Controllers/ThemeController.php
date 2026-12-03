<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ThemeController extends Controller
{
    public function toggle(Request $request)
    {
        $user = Auth::user();
        $user->update(['theme' => $user->isDarkMode() ? 'light' : 'dark']);

        return back();
    }
}
