<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

class PartFirstData extends Model
{
    protected $table = 'partners_part_first_data';

    protected $fillable = [
        'data',
        'svg',
    ];

    protected $casts = [
        'svg' => 'boolean',
    ];
}
