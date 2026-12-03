<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Tag extends Model
{
    protected $fillable = ['user_id', 'name', 'slug'];

    public static function findOrCreateForUser(int $userId, string $name): static
    {
        $slug = Str::slug($name) ?: 'tag';

        return static::firstOrCreate(
            ['user_id' => $userId, 'slug' => $slug],
            ['name' => $name]
        );
    }

    /** Parse a comma-separated tag string into persisted Tag models. */
    public static function syncFromString(int $userId, ?string $input): array
    {
        $names = collect(explode(',', (string) $input))
            ->map(fn ($name) => trim($name))
            ->filter()
            ->unique()
            ->take(20)
            ->values();

        return $names->map(fn ($name) => static::findOrCreateForUser($userId, $name)->id)->all();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function notes(): BelongsToMany
    {
        return $this->belongsToMany(Note::class)->withTimestamps();
    }
}
