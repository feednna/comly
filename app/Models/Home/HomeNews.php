<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $date
 * @property string|null $img
 * @property string|null $url
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Home\HomeNewsTag> $tags
 * @property-read int|null $tags_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews whereImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNews whereUrl($value)
 * @mixin \Eloquent
 */
class HomeNews extends Model
{
    protected $table = 'home_news';

    protected $fillable = [
        'title',
        'date',
        'img',
        'url',
        'sort',
    ];

    public function tags()
    {
        return $this->hasMany(HomeNewsTag::class, 'news_id');
    }
}
