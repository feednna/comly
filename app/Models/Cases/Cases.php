<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $name
 * @property string $slug
 * @property string|null $img
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $sort
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cases\CaseDetailBlock> $detailBlocks
 * @property-read int|null $detail_blocks_count
 * @property-read mixed $image_url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cases\CaseRecommend> $recommends
 * @property-read int|null $recommends_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cases\CaseTag> $tags
 * @property-read int|null $tags_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereImg($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Cases whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Cases extends Model
{
        protected $table = 'cases';
        protected $fillable = ['title', 'slug', 'img', 'active', 'name',];

        // public function tags()
        // {
        //     return $this->hasMany(CaseTag::class, 'case_id');
        // }

        public function detailBlocks()
        {
            return $this->hasMany(CaseDetailBlock::class, 'case_id')->orderBy('sort');
        }

        public function recommends()
        {
            return $this->hasMany(CaseRecommend::class, 'case_id')->orderBy('sort');
        }

        public function services()
        {
            return $this->belongsToMany(
                \App\Models\Service::class,
                'case_service',
                'cases_id',
                'service_id'
            );
        }
        public function getImageUrlAttribute()
        {
            return $this->img ? asset('images/icons/' . $this->img) : null;
        }
}
