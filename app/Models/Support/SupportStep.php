<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

class SupportStep extends Model
{
    protected $fillable = ['title', 'list', 'img'];
    protected $casts = [
        'list' => 'array',
    ];
}
