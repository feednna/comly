<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $case_id
 * @property string|null $text
 * @property string|null $video
 * @property string|null $poster
 * @property array<array-key, mixed>|null $author
 * @property string|null $link
 * @property int $active
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Cases\Cases $case
 * @property-read mixed $poster_url
 * @property-read mixed $video_url
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereAuthor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereCaseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend wherePoster($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseRecommend whereVideo($value)
 * @mixin \Eloquent
 */
class CaseRecommend extends Model
{
    protected $table = 'case_recommends';
    protected $fillable = [
        'case_id', 'text', 'video', 'poster', 'author', 'link', 'active', 'sort'
    ];

    protected $casts = [
        'author' => 'array',
    ];

    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id');
    }

    public function getVideoUrlAttribute()
    {
        return $this->video ? asset('video/' . $this->video) : null;
    }

    public function getPosterUrlAttribute()
    {
        return $this->poster ? asset('images/cases/' . $this->poster) : null;
    }
}
