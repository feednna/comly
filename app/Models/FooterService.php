<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $link
 * @property int $sort
 * @property int $disabled
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService whereDisabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterService whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class FooterService extends Model
{
    protected $fillable = ['title', 'link', 'sort', 'disabled'];
}
