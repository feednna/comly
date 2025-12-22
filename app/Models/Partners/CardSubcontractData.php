<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

class CardSubcontractData extends Model
{
    protected $table = 'partners_card_subcontract_data';

    protected $fillable = [
        'title',
        'description',
        'image',
    ];
}
