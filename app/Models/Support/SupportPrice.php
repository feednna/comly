<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string|null $time
 * @property string|null $value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice whereTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportPrice whereValue($value)
 * @mixin \Eloquent
 */
class SupportPrice extends Model
{
    protected $fillable = ['title', 'description', 'time', 'value'];
}
