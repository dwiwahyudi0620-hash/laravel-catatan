<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Note;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status', 'active');

        $query = $user->notes()->with(['category', 'tags']);

        if ($status === 'trashed') {
            $query->onlyTrashed();
        } elseif ($status === 'archived') {
            $query->where('is_archived', true);
        } elseif ($status === 'pinned') {
            $query->where('is_pinned', true)->where('is_archived', false);
        } elseif ($status === 'starred') {
            $query->where('is_starred', true)->where('is_archived', false);
        } else {
            $status = 'active';
            $query->where('is_archived', false);
        }

        $query->search($request->query('search'));

        if ($request->filled('category')) {
            $query->where('category_id', $request->query('category'));
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $request->query('tag')));
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'oldest' => $query->orderBy('created_at'),
            'title' => $query->orderBy('title'),
            'reminder' => $query->orderByRaw('remind_at IS NULL, remind_at ASC')->orderBy('updated_at', 'desc'),
            default => $query->orderBy('is_pinned', 'desc')->orderBy('updated_at', 'desc'),
        };

        $notes = $query->paginate(12)->withQueryString();
        $categories = $user->categories()->orderBy('name')->get();
        $tags = $user->tags()->orderBy('name')->get();
        $counts = [
            'active' => $user->notes()->where('is_archived', false)->count(),
            'pinned' => $user->notes()->where('is_pinned', true)->where('is_archived', false)->count(),
            'starred' => $user->notes()->where('is_starred', true)->where('is_archived', false)->count(),
            'archived' => $user->notes()->where('is_archived', true)->count(),
            'trashed' => $user->notes()->onlyTrashed()->count(),
        ];

        return view('notes.index', compact('notes', 'categories', 'tags', 'counts', 'status', 'sort'));
    }

    public function create()
    {
        $user = Auth::user();

        return view('notes.create', [
            'categories' => $user->categories()->orderBy('name')->get(),
            'note' => new Note(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateNote($request);

        $note = Auth::user()->notes()->create($data);
        $note->tags()->sync(Tag::syncFromString(Auth::id(), $request->input('tags')));

        return redirect()->route('notes.show', $note)->with('status', 'Catatan berhasil dibuat.');
    }

    public function show(Note $note)
    {
        $this->authorizeNote($note);
        $note->load(['category', 'tags', 'attachments']);

        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        $this->authorizeNote($note);

        return view('notes.edit', [
            'note' => $note->load('tags'),
            'categories' => Auth::user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Note $note)
    {
        $this->authorizeNote($note);
        $data = $this->validateNote($request);

        $note->update($data);
        $note->tags()->sync(Tag::syncFromString(Auth::id(), $request->input('tags')));

        return redirect()->route('notes.show', $note)->with('status', 'Catatan berhasil diperbarui.');
    }

    public function destroy(Note $note)
    {
        $this->authorizeNote($note);
        $note->delete();

        return redirect()->route('notes.index')->with('status', 'Catatan dipindah ke Sampah.');
    }

    public function trash(Request $request)
    {
        $notes = Auth::user()->notes()->onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(12);

        return view('notes.trash', compact('notes'));
    }

    public function restore(string $id)
    {
        $note = Auth::user()->notes()->onlyTrashed()->findOrFail($id);
        $note->restore();

        return redirect()->route('notes.trash')->with('status', 'Catatan dipulihkan.');
    }

    public function forceDestroy(string $id)
    {
        $note = Auth::user()->notes()->onlyTrashed()->findOrFail($id);
        foreach ($note->attachments as $attachment) {
            if ($attachment->path) {
                Storage::disk('public')->delete($attachment->path);
            }
        }
        $note->forceDelete();

        return redirect()->route('notes.trash')->with('status', 'Catatan dihapus permanen.');
    }

    public function togglePin(Note $note)
    {
        $this->authorizeNote($note);
        $note->update(['is_pinned' => ! $note->is_pinned]);

        return back()->with('status', $note->is_pinned ? 'Catatan disematkan.' : 'Sematan dilepas.');
    }

    public function toggleArchive(Note $note)
    {
        $this->authorizeNote($note);
        $note->update(['is_archived' => ! $note->is_archived]);

        return back()->with('status', $note->is_archived ? 'Catatan diarsipkan.' : 'Catatan dikeluarkan dari arsip.');
    }

    public function toggleStar(Note $note)
    {
        $this->authorizeNote($note);
        $note->update(['is_starred' => ! $note->is_starred]);

        return back()->with('status', $note->is_starred ? 'Catatan ditandai favorit.' : 'Favorit dilepas.');
    }

    public function exportMarkdown(Note $note)
    {
        $this->authorizeNote($note);

        $filename = Str::slug($note->title ?: 'catatan', '-') . '.md';

        return response($note->content ?? '', 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function exportAll()
    {
        $notes = Auth::user()->notes()->with(['category', 'tags', 'attachments'])->get();

        $payload = $notes->map(fn (Note $note) => [
            'id' => $note->id,
            'external_id' => $note->external_id,
            'title' => $note->title,
            'content' => $note->content,
            'category' => $note->category?->name,
            'tags' => $note->tags->pluck('name')->all(),
            'color' => $note->color,
            'is_pinned' => $note->is_pinned,
            'is_archived' => $note->is_archived,
            'is_starred' => $note->is_starred,
            'remind_at' => $note->remind_at?->toDateTimeString(),
            'created_at' => $note->created_at?->toDateTimeString(),
            'updated_at' => $note->updated_at?->toDateTimeString(),
            'attachments' => $note->attachments->map(fn (Attachment $a) => [
                'name' => $a->original_name,
                'url' => $a->displayUrl(),
            ])->all(),
        ])->all();

        return response()->json($payload, 200, [
            'Content-Disposition' => 'attachment; filename="catatan-pak-wi-export.json"',
        ]);
    }

    public function createShareLink(Note $note)
    {
        $this->authorizeNote($note);

        if (! $note->share_token) {
            $note->update(['share_token' => Str::random(32)]);
        }

        $url = \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'public.notes.show',
            now()->addDays(30),
            ['token' => $note->share_token]
        );

        return back()->with('share_url', $url)->with('status', 'Tautan publik dibuat (berlaku 30 hari).');
    }

    public function revokeShareLink(Note $note)
    {
        $this->authorizeNote($note);
        $note->update(['share_token' => null]);

        return back()->with('status', 'Tautan publik dicabut.');
    }

    public function uploadAttachment(Request $request, Note $note)
    {
        $this->authorizeNote($note);

        $request->validate([
            'files' => 'required|array|max:5',
            'files.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,txt,zip',
        ]);

        foreach ($request->file('files') as $file) {
            $path = $file->store("attachments/{$note->id}", 'public');
            $note->attachments()->create([
                'user_id' => Auth::id(),
                'path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        return back()->with('status', 'Lampiran berhasil diunggah.');
    }

    public function attachUrl(Request $request, Note $note)
    {
        $this->authorizeNote($note);

        $request->validate([
            'url' => 'required|url|max:2048',
            'name' => 'nullable|string|max:255',
        ]);

        $note->attachments()->create([
            'user_id' => Auth::id(),
            'url' => $request->input('url'),
            'original_name' => $request->input('name') ?: $request->input('url'),
        ]);

        return back()->with('status', 'Tautan lampiran ditambahkan.');
    }

    public function deleteAttachment(Note $note, Attachment $attachment)
    {
        $this->authorizeNote($note);
        abort_unless($attachment->note_id === $note->id, 404);

        if ($attachment->path) {
            Storage::disk('public')->delete($attachment->path);
        }
        $attachment->delete();

        return back()->with('status', 'Lampiran dihapus.');
    }

    protected function authorizeNote(Note $note): void
    {
        abort_unless($note->user_id === Auth::id(), 403);
    }

    protected function validateNote(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', Auth::id())],
            'color' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'is_pinned' => 'sometimes|boolean',
            'is_archived' => 'sometimes|boolean',
            'is_starred' => 'sometimes|boolean',
            'remind_at' => 'nullable|date',
        ]);
    }
}
