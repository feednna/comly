<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $icon
 * @property array<array-key, mixed> $items
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage whereItems($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAdvantage whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SupportAdvantage extends Model
{
    protected $fillable = ['title', 'icon', 'items'];
    protected $casts = [
        'items' => 'array',
    ];
}
