<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;

class AdvantageSimple extends Model
{
    protected $table = 'bitrix_advantage_simple';

    protected $fillable = [
        'title',
        'icon',
    ];
}
