<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    protected $fillable = [
        'note_id', 'user_id', 'path', 'url', 'original_name', 'mime_type', 'size',
    ];

    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isImage(): bool
    {
        if ($this->url) {
            return (bool) preg_match('/\.(png|jpe?g|gif|webp|svg)(\?.*)?$/i', $this->url);
        }

        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function displayUrl(): ?string
    {
        if ($this->url) {
            return $this->url;
        }

        return $this->path ? Storage::disk('public')->url($this->path) : null;
    }
}
