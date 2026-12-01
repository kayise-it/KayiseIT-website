<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'icon_color',
        'features',
        'cta_text',
        'cta_route',
        'show_on_frontend',
        'display_order',
    ];

    protected $casts = [
        'features' => 'array',
        'show_on_frontend' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Scope to get only products visible on frontend
     */
    public function scopeVisibleOnFrontend($query)
    {
        return $query->where('show_on_frontend', true);
    }

    /**
     * Scope to order by display order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc')->orderBy('name', 'asc');
    }

    /**
     * One line on the public card: why this product exists.
     */
    public function pitch(): string
    {
        return match ($this->slug) {
            'kit-accounting' => 'Run invoices, VAT, and payments from one ledger.',
            'qr-code-generator' => 'Make a code for a poster, form, or counter in a minute.',
            'asset-management' => 'Know what you own, where it is, and who has it.',
            'project-management' => 'See the work, the owner, and the date in one place.',
            'document-management' => 'Pull up the file a client asked for without searching inboxes.',
            default => (string) $this->description,
        };
    }
}
