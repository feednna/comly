<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

class RecData extends Model
{
    protected $table = 'partners_rec_data';

    protected $fillable = [
        'text',
        'author_name',
        'author_job',
        'link',
    ];
}
