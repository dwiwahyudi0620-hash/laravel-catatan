<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ReminderAndImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_reminders_due_command_lists_overdue_notes(): void
    {
        $user = User::factory()->create();
        Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Pengingat Terlambat',
            'remind_at' => now()->subHour(),
        ]);
        Note::factory()->create([
            'user_id' => $user->id,
            'title' => 'Pengingat Nanti',
            'remind_at' => now()->addDays(5),
        ]);

        $this->artisan('reminders:due')
            ->expectsOutputToContain('Pengingat Terlambat')
            ->doesntExpectOutputToContain('Pengingat Nanti')
            ->assertExitCode(0);
    }

    public function test_import_csv_command_imports_notes(): void
    {
        $csv = tempnam(sys_get_temp_dir(), 'notes') . '.csv';
        file_put_contents($csv, "id,kategori,judul,tanggal,isi\n"
            . "referensi-contoh,referensi,Contoh Impor,2026-11-24,\"Isi contoh, dengan koma\"\n"
            . "harian-contoh,harian,Contoh Harian,2026-11-24,Isi harian\n");

        $this->artisan('notes:import-csv', ['file' => $csv, '--user' => 'pakwi@example.com'])
            ->assertExitCode(0);

        $this->assertDatabaseHas('notes', ['external_id' => 'referensi-contoh', 'title' => 'Contoh Impor']);
        $this->assertDatabaseHas('notes', ['external_id' => 'harian-contoh', 'title' => 'Contoh Harian']);
        $this->assertDatabaseHas('categories', ['slug' => 'referensi']);
        $this->assertDatabaseCount('notes', 2);

        // Impor kedua tanpa --force: duplikat dilewati.
        $this->artisan('notes:import-csv', ['file' => $csv, '--user' => 'pakwi@example.com'])
            ->assertExitCode(0);
        $this->assertDatabaseCount('notes', 2);

        unlink($csv);
    }
}
