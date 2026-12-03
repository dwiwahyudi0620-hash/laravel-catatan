<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiTokenController extends Controller
{
    public function index()
    {
        $tokens = Auth::user()->tokens()->orderBy('created_at', 'desc')->get();

        return view('api-tokens.index', compact('tokens'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $token = Auth::user()->createToken($data['name'], ['notes:read', 'notes:write']);

        return back()->with('plain_token', $token->plainTextToken)->with('status', 'Token dibuat. Salin sekarang — token ini hanya ditampilkan sekali.');
    }

    public function destroy(Request $request, string $id)
    {
        $token = Auth::user()->tokens()->findOrFail($id);
        $token->delete();

        return back()->with('status', 'Token dicabut.');
    }
}
