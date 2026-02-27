<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property array<array-key, mixed>|null $lines
 * @property array<array-key, mixed>|null $lines_mob
 * @property string|null $digit_png
 * @property string|null $digit_svg
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $digit_png_url
 * @property-read mixed $digit_svg_url
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond whereDigitPng($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond whereDigitSvg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond whereLines($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond whereLinesMob($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeSecond whereUpdatedAt($value)
 * @mixin \Eloquent
 */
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
