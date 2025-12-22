<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

class CardBlueData extends Model
{
    protected $table = 'partners_card_blue_data';

    protected $fillable = [
        'title',
    ];
}
