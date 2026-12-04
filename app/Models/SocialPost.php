<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SocialPost extends Model
{
    protected $fillable = [
        'user_id',
        'body',
        'media_path',
        'media_type',
        'source_type',
        'source_id',
        'scheduled_at',
        'status',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function targets(): HasMany
    {
        return $this->hasMany(SocialPostTarget::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function toPublisherArray(): array
    {
        return [
            'id' => $this->id,
            'body' => (string) $this->body,
            'media_path' => $this->media_path,
            'media_type' => $this->media_type,
            'status' => $this->status,
        ];
    }
}
