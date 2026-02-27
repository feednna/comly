<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $time
 * @property string $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price whereTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Price whereValue($value)
 * @mixin \Eloquent
 */
class Price extends Model
{
    protected $table = 'bitrix_price';

    protected $fillable = [
        'title',
        'time',
        'value',
    ];
}
