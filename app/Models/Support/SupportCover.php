<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

class SupportCover extends Model
{
    protected $fillable = ['title', 'list'];
    protected $casts = [
        'list' => 'array',
    ];
}
