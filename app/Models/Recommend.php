<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $text
 * @property string|null $author_name
 * @property string|null $author_job
 * @property string|null $link
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend whereAuthorJob($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend whereAuthorName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Recommend whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Recommend extends Model
{
    protected $fillable = ['text','author_name','author_job','link','sort'];
}
