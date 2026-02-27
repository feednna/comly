<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $type
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Cases\CaseFilterTag> $tags
 * @property-read int|null $tags_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CaseFilter whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CaseFilter extends Model
{
    protected $table = 'case_filters';
    protected $fillable = ['title', 'type', 'active'];

    public function tags()
    {
        return $this->hasMany(CaseFilterTag::class);
    }
}
