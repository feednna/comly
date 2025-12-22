<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recommend extends Model
{
    protected $fillable = ['text','author_name','author_job','link','sort'];
}
