<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property array<array-key, mixed> $list
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportCover newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportCover newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportCover query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportCover whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportCover whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportCover whereList($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportCover whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportCover whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SupportCover extends Model
{
    protected $fillable = ['title', 'list'];
    protected $casts = [
        'list' => 'array',
    ];
}
