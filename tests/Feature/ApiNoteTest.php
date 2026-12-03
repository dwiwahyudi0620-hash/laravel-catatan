<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiNoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_api_requests_are_rejected(): void
    {
        $this->getJson('/api/v1/notes')->assertUnauthorized();
        $this->postJson('/api/v1/notes', ['title' => 'x'])->assertUnauthorized();
    }

    public function test_token_can_create_list_and_show_notes(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('asisten', ['notes:read', 'notes:write'])->plainTextToken;

        $create = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/notes', [
                'title' => 'Catatan dari API',
                'content' => 'Isi lewat API',
                'category' => 'referensi',
                'tags' => 'api, uji',
                'remind_at' => now()->addDay()->format('Y-m-d H:i:s'),
            ]);

        $create->assertCreated()->assertJsonPath('title', 'Catatan dari API');
        $noteId = $create->json('id');

        $this->assertDatabaseHas('notes', ['id' => $noteId, 'external_id' => null]);
        $this->assertDatabaseHas('categories', ['user_id' => $user->id, 'slug' => 'referensi']);

        $list = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/notes?search=API');
        $list->assertOk()->assertJsonCount(1, 'data');

        $show = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/v1/notes/{$noteId}");
        $show->assertOk()->assertJsonPath('title', 'Catatan dari API');
    }

    public function test_other_user_cannot_view_note_via_api(): void
    {
        $owner = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $owner->id, 'title' => 'Milik Pemilik']);

        $other = User::factory()->create();
        $otherToken = $other->createToken('lain', ['notes:read'])->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$otherToken}")
            ->getJson("/api/v1/notes/{$note->id}")
            ->assertForbidden();
    }

    public function test_api_validates_title(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('asisten')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/notes', ['content' => 'tanpa judul'])
            ->assertUnprocessable();
    }
}
