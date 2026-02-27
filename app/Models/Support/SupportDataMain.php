<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $title
 * @property string|null $description
 * @property string|null $breadcrumbs_title_mobile
 * @property string|null $breadcrumbs_title
 * @property string|null $breadcrumbs_url
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain whereBreadcrumbsTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain whereBreadcrumbsTitleMobile($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain whereBreadcrumbsUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportDataMain whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SupportDataMain extends Model
{
    use HasFactory;

    protected $table = 'support_data_mains';

    protected $fillable = [
        'title',
        'description',
        'breadcrumbs_title_mobile',
        'breadcrumbs_title',
        'breadcrumbs_url',
    ];
}
