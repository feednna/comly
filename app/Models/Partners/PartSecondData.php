<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

class PartSecondData extends Model
{
    protected $table = 'partners_part_second_data';

    protected $fillable = [
        'data',
        'svg',
    ];

    protected $casts = [
        'svg' => 'boolean',
    ];
}
