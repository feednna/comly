<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

class HomeSecond extends Model
{
    protected $table = 'home_second';

    protected $fillable = [
        'lines',
        'lines_mob',
        'digit_png',
        'digit_svg',
    ];

    protected $casts = [
        'lines' => 'array',
        'lines_mob' => 'array',
    ];

    public function getDigitPngUrlAttribute()
    {
        return $this->digit_png ? asset('images/icons/' . $this->digit_png) : null;
    }

    public function getDigitSvgUrlAttribute()
    {
        return $this->digit_svg ? asset('images/icons/' . $this->digit_svg) : null;
    }

}
