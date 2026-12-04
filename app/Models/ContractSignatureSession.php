<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContractSignatureSession extends Model
{
    public const STATUS_OPEN = 'open';

    public const STATUS_SAVED = 'saved';

    public const STATUS_CONSUMED = 'consumed';

    protected $fillable = [
        'employee_contract_id', 'token_hash', 'device_token_hash', 'strokes',
        'image_path', 'status', 'expires_at', 'saved_at',
    ];

    protected $casts = [
        'strokes' => 'array',
        'expires_at' => 'datetime',
        'saved_at' => 'datetime',
    ];

    protected $hidden = ['token_hash', 'device_token_hash'];

    public function contract(): BelongsTo
    {
        return $this->belongsTo(EmployeeContract::class, 'employee_contract_id');
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN && $this->expires_at->isFuture();
    }
}
