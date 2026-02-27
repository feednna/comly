<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property array<array-key, mixed> $list
 * @property string|null $img
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep whereImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep whereList($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportStep whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SupportStep extends Model
{
    protected $fillable = ['title', 'list', 'img'];
    protected $casts = [
        'list' => 'array',
    ];
}
