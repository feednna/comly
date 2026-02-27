<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $title
 * @property string|null $description
 * @property string|null $banner
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent whereBanner($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CasesPageContent whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CasesPageContent extends Model
{
    protected $table = 'cases_page_content';
    protected $fillable = ['title', 'description', 'banner', 'active'];

//    public function getBannerUrlAttribute()
//    {
//        return $this->banner ? asset('images/cases/' . $this->banner) : null;
//    }
}
