<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportNotesCsv extends Command
{
    protected $signature = 'notes:import-csv {file : Path ke file CSV}
        {--user= : Email pemilik catatan (dibuat bila belum ada)}
        {--force : Impor ulang catatan yang external_id-nya sudah ada}';

    protected $description = 'Impor catatan dari CSV (kolom: id, kategori, judul, tanggal, isi).';

    public function handle(): int
    {
        $file = $this->argument('file');

        if (! is_file($file) || ! is_readable($file)) {
            $this->error("File tidak ditemukan atau tidak bisa dibaca: {$file}");
            return self::FAILURE;
        }

        $email = $this->option('user') ?: 'admin@catatan.local';
        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Pak Wi', 'password' => Str::random(32), 'email_verified_at' => now()]
        );

        if ($user->wasRecentlyCreated) {
            $this->warn("Pengguna baru dibuat: {$email} (kata sandi acak — segera atur ulang lewat halaman profil).");
        }

        $handle = fopen($file, 'r');
        $header = fgetcsv($handle);

        if (! $header || array_map('strtolower', $header) !== ['id', 'kategori', 'judul', 'tanggal', 'isi']) {
            $this->error('Header CSV harus: id, kategori, judul, tanggal, isi');
            fclose($handle);
            return self::FAILURE;
        }

        $imported = 0;
        $skipped = 0;
        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;

            if (count($row) < 5 || trim((string) ($row[2] ?? '')) === '') {
                $skipped++;
                continue;
            }

            [$externalId, $categoryName, $title, $date, $content] = $row;

            $exists = $user->notes()->where('external_id', $externalId)->exists();
            if ($exists && ! $this->option('force')) {
                $skipped++;
                continue;
            }

            $categoryId = null;
            if (trim((string) $categoryName) !== '') {
                $categoryId = Category::findOrCreateForUser($user->id, trim((string) $categoryName))->id;
            }

            try {
                $createdAt = $date ? Carbon::parse($date) : now();
            } catch (\Throwable) {
                $createdAt = now();
            }

            $note = $user->notes()->updateOrCreate(
                ['external_id' => $externalId],
                [
                    'category_id' => $categoryId,
                    'title' => $title,
                    'content' => $content,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );

            // Tag otomatis: pakai nama kategori sebagai tag agar mudah difilter.
            if ($categoryName) {
                $note->tags()->syncWithoutDetaching([
                    Tag::findOrCreateForUser($user->id, trim((string) $categoryName))->id,
                ]);
            }

            $imported++;
        }

        fclose($handle);

        $this->info("Selesai: {$imported} catatan diimpor, {$skipped} baris dilewati (kosong/duplikat). Pemilik: {$email}.");

        return self::SUCCESS;
    }
}
