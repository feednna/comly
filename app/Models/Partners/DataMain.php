<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

class DataMain extends Model
{
    protected $table = 'partners_data_main';

    protected $fillable = [
        'title',
        'description',
    ];
}
