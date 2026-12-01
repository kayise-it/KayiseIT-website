<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Opaque Kit invoice pointer for website routing — not accounting SoT.
 */
class Invoice extends Model
{
    use HasFactory;

    protected $table = 'kit_invoice_refs';

    protected $fillable = [
        'user_id',
        'invoice_no',
        'kit_invoice_id',
        'kit_synced_at',
        'invoice_status',
    ];

    protected $casts = [
        'kit_synced_at' => 'datetime',
    ];

    /**
     * Last Kit payload totals for the current request (not persisted).
     *
     * @var array{sub_total?: float, vat_amount?: float, total?: float}|null
     */
    public ?array $kitDisplay = null;

    public function isKitBacked(): bool
    {
        return filled($this->kit_invoice_id);
    }

    public function getTotalPriceAttribute(): ?float
    {
        return isset($this->kitDisplay['sub_total']) ? (float) $this->kitDisplay['sub_total'] : null;
    }

    public function getVatAttribute(): ?float
    {
        return isset($this->kitDisplay['vat_amount']) ? (float) $this->kitDisplay['vat_amount'] : null;
    }

    public function getTotalVatAttribute(): ?float
    {
        return isset($this->kitDisplay['total']) ? (float) $this->kitDisplay['total'] : null;
    }
}
