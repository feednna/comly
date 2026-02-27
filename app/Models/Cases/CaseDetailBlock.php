<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $case_id
 * @property string $type
 * @property string|null $title
 * @property string|null $text
 * @property array<array-key, mixed>|null $extra
 * @property int $active
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Cases\Cases $case
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereCaseId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereExtra($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseDetailBlock whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CaseDetailBlock extends Model
{
    protected $table = 'case_detail_blocks';
    protected $fillable = ['case_id', 'type', 'title', 'text', 'extra', 'active', 'sort'];

    protected $casts = [
        'extra' => 'array',
    ];

    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id');
    }
}
