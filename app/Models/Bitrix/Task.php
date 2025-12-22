<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'bitrix_task';

    protected $fillable = [
        'title',
        'description',
    ];
}
