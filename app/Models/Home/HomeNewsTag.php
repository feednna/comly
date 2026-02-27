<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $news_id
 * @property string $title
 * @property int $green
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Home\HomeNews $news
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag whereGreen($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag whereNewsId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsTag whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class HomeNewsTag extends Model
{
    protected $table = 'home_news_tags';

    protected $fillable = [
        'news_id',
        'title',
        'green',
        'sort',
    ];

    public function news()
    {
        return $this->belongsTo(HomeNews::class, 'news_id');
    }
}
