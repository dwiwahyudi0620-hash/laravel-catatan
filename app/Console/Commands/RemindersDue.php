<?php

namespace App\Console\Commands;

use App\Models\Note;
use Illuminate\Console\Command;

class RemindersDue extends Command
{
    protected $signature = 'reminders:due {--hours=24 : Tampilkan pengingat yang jatuh tempo dalam N jam ke depan}';

    protected $description = 'Menampilkan catatan yang pengingatnya sudah jatuh tempo dan yang akan jatuh tempo.';

    public function handle(): int
    {
        $hours = (int) $this->option('hours');

        $overdue = Note::with('user')
            ->where('is_archived', false)
            ->whereNotNull('remind_at')
            ->where('remind_at', '<=', now())
            ->orderBy('remind_at')
            ->get();

        $upcoming = Note::with('user')
            ->where('is_archived', false)
            ->whereNotNull('remind_at')
            ->where('remind_at', '>', now())
            ->where('remind_at', '<=', now()->addHours($hours))
            ->orderBy('remind_at')
            ->get();

        if ($overdue->isEmpty() && $upcoming->isEmpty()) {
            $this->info('Tidak ada pengingat yang jatuh tempo.');
            return self::SUCCESS;
        }

        $rows = fn ($notes, $status) => $notes->map(fn (Note $note) => [
            $note->id,
            $note->title,
            $note->user->email,
            $note->remind_at->format('Y-m-d H:i'),
            $status,
        ])->all();

        if ($overdue->isNotEmpty()) {
            $this->warn('Jatuh tempo (' . $overdue->count() . '):');
            $this->table(['ID', 'Judul', 'Pemilik', 'Pengingat', 'Status'], $rows($overdue, 'TERLAMBAT'));
        }

        if ($upcoming->isNotEmpty()) {
            $this->info("Akan jatuh tempo dalam {$hours} jam (" . $upcoming->count() . '):');
            $this->table(['ID', 'Judul', 'Pemilik', 'Pengingat', 'Status'], $rows($upcoming, 'SEGERA'));
        }

        return self::SUCCESS;
    }
}
