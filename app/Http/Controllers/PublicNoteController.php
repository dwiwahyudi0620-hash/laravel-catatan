<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class PublicNoteController extends Controller
{
    public function show(Request $request, string $token)
    {
        $note = Note::where('share_token', $token)->with(['category', 'tags', 'attachments'])->firstOrFail();

        return view('notes.public', compact('note'));
    }
}
