<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function makeUser(UserRole $role, array $overrides = []): User
    {
        return User::factory()->create(array_merge(['role' => $role], $overrides));
    }

    public function test_regular_user_cannot_open_user_management(): void
    {
        $user = $this->makeUser(UserRole::User);

        $this->actingAs($user)->get(route('users.index'))->assertForbidden();
        $this->actingAs($user)->get(route('users.create'))->assertForbidden();
    }

    public function test_admin_can_create_user_but_not_super_admin(): void
    {
        $admin = $this->makeUser(UserRole::Admin);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Guru Baru',
                'email' => 'guru@example.com',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role' => UserRole::User->value,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['email' => 'guru@example.com', 'role' => 'user']);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Calon Super',
                'email' => 'super@example.com',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role' => UserRole::SuperAdmin->value,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'super@example.com']);
    }

    public function test_admin_cannot_touch_super_admin_account(): void
    {
        $admin = $this->makeUser(UserRole::Admin);
        $super = $this->makeUser(UserRole::SuperAdmin);

        $this->actingAs($admin)->get(route('users.edit', $super))->assertForbidden();
        $this->actingAs($admin)->post(route('users.toggle-active', $super))->assertForbidden();
        $this->actingAs($admin)->post(route('users.reset-password', $super))->assertForbidden();
        $this->actingAs($admin)->delete(route('users.destroy', $super))->assertForbidden();
    }

    public function test_super_admin_can_manage_all_users(): void
    {
        $super = $this->makeUser(UserRole::SuperAdmin);
        $target = $this->makeUser(UserRole::User);

        $this->actingAs($super)->get(route('users.index'))->assertOk()->assertSee($target->email);

        $this->actingAs($super)
            ->put(route('users.update', $target), [
                'name' => 'Nama Baru',
                'email' => $target->email,
                'role' => UserRole::Admin->value,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertEquals(UserRole::Admin, $target->fresh()->role);

        // Reset kata sandi menampilkan kata sandi sementara sekali saja.
        $this->actingAs($super)
            ->post(route('users.reset-password', $target))
            ->assertRedirect()
            ->assertSessionHas('temporary_password');

        // Nonaktifkan lalu hapus.
        $this->actingAs($super)->post(route('users.toggle-active', $target))->assertRedirect();
        $this->assertFalse($target->fresh()->is_active);

        $this->actingAs($super)->delete(route('users.destroy', $target))->assertRedirect(route('users.index'));
        $this->assertDatabaseMissing('users', ['id' => $target->id]);
    }

    public function test_super_admin_cannot_delete_or_deactivate_self(): void
    {
        $super = $this->makeUser(UserRole::SuperAdmin);

        $this->actingAs($super)->delete(route('users.destroy', $super))->assertForbidden();
        $this->actingAs($super)->post(route('users.toggle-active', $super))->assertForbidden();
    }

    public function test_super_admin_cannot_demote_self(): void
    {
        $super = $this->makeUser(UserRole::SuperAdmin);
        $other = $this->makeUser(UserRole::SuperAdmin);

        // Dengan dua super admin, menurunkan salah satu boleh.
        $this->actingAs($super)
            ->put(route('users.update', $other), [
                'name' => $other->name,
                'email' => $other->email,
                'role' => UserRole::Admin->value,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertEquals(UserRole::Admin, $other->fresh()->role);

        // Kini tinggal satu super admin: mencoba menurunkan diri sendiri
        // diabaikan — perannya tetap super admin.
        $this->actingAs($super)
            ->put(route('users.update', $super), [
                'name' => $super->name,
                'email' => $super->email,
                'role' => UserRole::User->value,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertEquals(UserRole::SuperAdmin, $super->fresh()->role);
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        $user = $this->makeUser(UserRole::User, ['is_active' => false]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_note_visibility_by_role(): void
    {
        $owner = $this->makeUser(UserRole::User);
        $note = Note::factory()->create(['user_id' => $owner->id, 'title' => 'Catatan Milik Orang']);

        $stranger = $this->makeUser(UserRole::User);
        $this->actingAs($stranger)->get(route('notes.show', $note))->assertForbidden();
        $this->actingAs($stranger)->get(route('notes.edit', $note))->assertForbidden();

        $admin = $this->makeUser(UserRole::Admin);
        $this->actingAs($admin)->get(route('notes.show', $note))->assertOk();
        $this->actingAs($admin)->get(route('notes.edit', $note))->assertForbidden();

        $super = $this->makeUser(UserRole::SuperAdmin);
        $this->actingAs($super)->get(route('notes.show', $note))->assertOk();
        $this->actingAs($super)->get(route('notes.edit', $note))->assertOk();
    }

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertNotFound();
    }

    public function test_admin_sees_system_stats_on_dashboard(): void
    {
        $admin = $this->makeUser(UserRole::Admin);
        $this->makeUser(UserRole::User);

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Statistik Sistem');
    }

    public function test_regular_user_dashboard_has_no_system_stats(): void
    {
        $user = $this->makeUser(UserRole::User);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Statistik Sistem');
    }
}
