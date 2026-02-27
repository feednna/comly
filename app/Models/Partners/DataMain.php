<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataMain newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataMain newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataMain query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataMain whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataMain whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataMain whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataMain whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DataMain whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class DataMain extends Model
{
    protected $table = 'partners_data_main';

    protected $fillable = [
        'title',
        'description',
    ];
}
