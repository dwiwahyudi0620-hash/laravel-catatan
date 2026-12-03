<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Note;
use App\Models\Tag;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $notes = $request->user()->notes()
            ->with(['category', 'tags'])
            ->where('is_archived', false)
            ->search($request->query('search'))
            ->orderBy('is_pinned', 'desc')
            ->orderBy('updated_at', 'desc')
            ->paginate(20);

        return response()->json($notes->through(fn (Note $note) => $this->serialize($note)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'tags' => 'nullable|string|max:1000',
            'remind_at' => 'nullable|date',
            'color' => 'nullable|string|regex:/^#[0-9a-fA-F]{6}$/',
            'is_pinned' => 'sometimes|boolean',
            'is_starred' => 'sometimes|boolean',
        ]);

        $noteData = [
            'title' => $data['title'],
            'content' => $data['content'] ?? null,
            'remind_at' => $data['remind_at'] ?? null,
            'color' => $data['color'] ?? null,
            'is_pinned' => $data['is_pinned'] ?? false,
            'is_starred' => $data['is_starred'] ?? false,
        ];

        if (! empty($data['category'])) {
            $noteData['category_id'] = \App\Models\Category::findOrCreateForUser(
                $request->user()->id, $data['category']
            )->id;
        }

        $note = $request->user()->notes()->create($noteData);
        $note->tags()->sync(Tag::syncFromString($request->user()->id, $data['tags'] ?? null));

        return response()->json($this->serialize($note->fresh(['category', 'tags'])), 201);
    }

    public function show(Request $request, Note $note)
    {
        abort_unless($note->user_id === $request->user()->id, 403);

        return response()->json($this->serialize($note->load(['category', 'tags'])));
    }

    protected function serialize(Note $note): array
    {
        return [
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
        ];
    }
}
