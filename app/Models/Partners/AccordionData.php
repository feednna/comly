<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

class AccordionData extends Model
{
    protected $table = 'partners_accordion_data';

    protected $fillable = [
        'title',
        'content',
    ];
}
