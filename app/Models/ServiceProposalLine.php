<?php

namespace App\Models;

use App\Support\KayiseOffers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceProposalLine extends Model
{
    protected $fillable = [
        'service_proposal_id',
        'service_package_id',
        'package_name',
        'description',
        'features',
        'selected_services',
        'pricing_model',
        'included',
        'cost_one_off',
        'cost_monthly',
        'margin_percent',
        'sell_one_off',
        'sell_monthly',
        'sort_order',
    ];

    protected $casts = [
        'features' => 'array',
        'selected_services' => 'array',
        'included' => 'boolean',
        'cost_one_off' => 'decimal:2',
        'cost_monthly' => 'decimal:2',
        'margin_percent' => 'decimal:2',
        'sell_one_off' => 'decimal:2',
        'sell_monthly' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(ServiceProposal::class, 'service_proposal_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class, 'service_package_id');
    }

    public function pricingModelLabel(): string
    {
        return KayiseOffers::pricingModelLabel($this->pricing_model);
    }

    public function recalculateSellPrices(): void
    {
        $margin = (float) $this->margin_percent;
        $this->sell_one_off = KayiseOffers::sellFromCost((float) $this->cost_one_off, $margin);
        $this->sell_monthly = KayiseOffers::sellFromCost((float) $this->cost_monthly, $margin);
    }
}
