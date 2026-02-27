<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccordionData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccordionData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccordionData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccordionData whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccordionData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccordionData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccordionData whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AccordionData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class AccordionData extends Model
{
    protected $table = 'partners_accordion_data';

    protected $fillable = [
        'title',
        'content',
    ];
}
