<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterService extends Model
{
    protected $fillable = ['title', 'link', 'sort', 'disabled'];
}
