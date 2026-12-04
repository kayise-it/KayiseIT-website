<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialPostTarget extends Model
{
    protected $fillable = [
        'social_post_id',
        'platform',
        'status',
        'platform_post_id',
        'error',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(SocialPost::class, 'social_post_id');
    }

    public function liveUrl(): ?string
    {
        if ($this->status !== 'sent' || ! $this->platform_post_id) {
            return null;
        }

        return match ($this->platform) {
            'x' => 'https://x.com/i/status/'.$this->platform_post_id,
            'facebook', 'facebook_personal' => 'https://www.facebook.com/'.$this->platform_post_id,
            'linkedin', 'linkedin_personal' => 'https://www.linkedin.com/feed/update/'.$this->platform_post_id,
            default => null,
        };
    }
}
