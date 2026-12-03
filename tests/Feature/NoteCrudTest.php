<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_notes(): void
    {
        $this->get(route('notes.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_create_list_update_and_soft_delete_note(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('notes.store'), [
                'title' => 'Catatan Uji',
                'content' => "# Halo\n\n- [ ] tugas satu\n- [x] tugas selesai",
                'tags' => 'sekolah, penting',
            ])
            ->assertRedirect();

        $note = Note::where('title', 'Catatan Uji')->firstOrFail();
        $this->assertEquals(2, $note->tags()->count());
        $this->assertStringContainsString('tugas satu', $note->renderedContent());
        $this->assertStringContainsString('type="checkbox"', $note->renderedContent());

        $this->actingAs($user)
            ->get(route('notes.index', ['search' => 'Uji']))
            ->assertOk()
            ->assertSee('Catatan Uji');

        $this->actingAs($user)
            ->put(route('notes.update', $note), [
                'title' => 'Catatan Uji Diubah',
                'content' => 'Isi baru',
                'tags' => 'sekolah',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('notes', ['id' => $note->id, 'title' => 'Catatan Uji Diubah']);

        $this->actingAs($user)
            ->delete(route('notes.destroy', $note))
            ->assertRedirect(route('notes.index'));

        $this->assertSoftDeleted('notes', ['id' => $note->id]);
    }

    public function test_user_can_restore_and_force_delete_note(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id]);
        $note->delete();

        $this->actingAs($user)
            ->post(route('notes.restore', $note->id))
            ->assertRedirect(route('notes.trash'));
        $this->assertDatabaseHas('notes', ['id' => $note->id, 'deleted_at' => null]);

        $note->delete();

        $this->actingAs($user)
            ->delete(route('notes.force-destroy', $note->id))
            ->assertRedirect(route('notes.trash'));
        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_user_cannot_view_other_users_note(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($other)->get(route('notes.show', $note))->assertForbidden();
    }

    public function test_note_can_be_pinned_archived_and_starred(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->post(route('notes.pin', $note))->assertRedirect();
        $this->actingAs($user)->post(route('notes.star', $note))->assertRedirect();
        $this->actingAs($user)->post(route('notes.archive', $note))->assertRedirect();

        $note->refresh();
        $this->assertTrue($note->is_pinned);
        $this->assertTrue($note->is_starred);
        $this->assertTrue($note->is_archived);
    }

    public function test_note_can_be_exported_as_markdown(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id, 'content' => '# Judul']);

        $this->actingAs($user)
            ->get(route('notes.export', $note))
            ->assertOk()
            ->assertHeader('content-disposition');
    }
}
