<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'name', 'slug', 'color'];

    public static function findOrCreateForUser(int $userId, string $name, ?string $color = null): static
    {
        $slug = Str::slug($name) ?: 'kategori';

        return static::firstOrCreate(
            ['user_id' => $userId, 'slug' => $slug],
            ['name' => $name, 'color' => $color ?? static::defaultColorFor($slug)]
        );
    }

    public static function defaultColorFor(string $slug): string
    {
        $palette = [
            'referensi' => '#2563EB',
            'harian' => '#059669',
            'orang' => '#D97706',
            'grup' => '#7C3AED',
            'ringkasan' => '#DB2777',
        ];

        return $palette[$slug] ?? '#0F766E';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}
