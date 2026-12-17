<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteVisitorDay extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'site_visitor_id',
        'visited_on',
        'pageviews',
    ];

    protected $casts = [
        'visited_on' => 'date',
        'pageviews' => 'integer',
    ];

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(SiteVisitor::class, 'site_visitor_id');
    }
}
