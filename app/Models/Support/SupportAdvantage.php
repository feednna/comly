<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

class SupportAdvantage extends Model
{
    protected $fillable = ['title', 'icon', 'items'];
    protected $casts = [
        'items' => 'array',
    ];
}
