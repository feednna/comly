<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cases\Cases;
/**
 * @property int $id
 * @property int $case_id
 * @property string $title
 * @property string|null $url
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Cases $case
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag whereCaseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseTag whereUrl($value)
 * @mixin \Eloquent
 */
class CaseTag extends Model
{
    protected $table = 'case_tags';
    protected $fillable = ['case_id', 'title', 'url', 'active'];

    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id');
    }
}
