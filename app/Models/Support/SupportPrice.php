<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

class SupportPrice extends Model
{
    protected $fillable = ['title', 'description', 'time', 'value'];
}
