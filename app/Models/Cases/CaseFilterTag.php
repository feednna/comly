<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $case_filter_id
 * @property string $name
 * @property string $link
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Cases\CaseFilter $filter
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag whereCaseFilterId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilterTag whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CaseFilterTag extends Model
{
    protected $table = 'case_filter_tags';
    protected $fillable = ['case_filter_id', 'name', 'link', 'active'];

    public function filter()
    {
        return $this->belongsTo(CaseFilter::class, 'case_filter_id');
    }
}
