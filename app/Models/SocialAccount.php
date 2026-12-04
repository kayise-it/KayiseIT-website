<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialAccount extends Model
{
    protected $fillable = [
        'platform',
        'display_name',
        'access_token',
        'refresh_token',
        'token_expires_at',
        'platform_user_id',
        'page_id',
        'extra',
    ];

    protected $casts = [
        'access_token' => 'encrypted',
        'refresh_token' => 'encrypted',
        'token_expires_at' => 'datetime',
        'extra' => 'array',
    ];

    /**
     * @return array<string, mixed>
     */
    public function toPublisherArray(): array
    {
        return [
            'id' => $this->id,
            'platform' => $this->platform,
            'display_name' => $this->display_name,
            'access_token' => (string) $this->access_token,
            'refresh_token' => $this->refresh_token,
            'token_expires_at' => $this->token_expires_at?->format('Y-m-d H:i:s'),
            'platform_user_id' => (string) $this->platform_user_id,
            'page_id' => $this->page_id,
            'extra' => $this->extra ?? [],
        ];
    }
}
