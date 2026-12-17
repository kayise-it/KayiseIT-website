<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SitePageDay extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'visited_on',
        'path',
        'views',
    ];

    protected $casts = [
        'visited_on' => 'date',
        'views' => 'integer',
    ];
}
