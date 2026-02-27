<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $text
 * @property string $author_name
 * @property string|null $author_job
 * @property string|null $link
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData whereAuthorJob($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData whereAuthorName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData whereLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RecData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class RecData extends Model
{
    protected $table = 'partners_rec_data';

    protected $fillable = [
        'text',
        'author_name',
        'author_job',
        'link',
    ];
}
