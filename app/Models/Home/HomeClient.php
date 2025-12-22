<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

class HomeClient extends Model
{
    protected $table = 'home_clients';

    protected $fillable = [
        'title',
        'svg',
        'sort',
    ];

    public function getSvgUrlAttribute()
    {
        return $this->svg ? asset('images/icons/' . $this->svg) : null;
    }
}
