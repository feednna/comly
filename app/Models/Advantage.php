<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property array<array-key, mixed>|null $items
 * @property string|null $icon
 * @property string|null $image
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage whereItems($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Advantage whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Advantage extends Model {
    protected $fillable = ['title','items','icon','image','sort'];
    protected $casts = ['items' => 'array'];
    public $timestamps = true;
}
