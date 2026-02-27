<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $title
 * @property string|null $text
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AboutPage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AboutPage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AboutPage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AboutPage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AboutPage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AboutPage whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AboutPage whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AboutPage whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class AboutPage extends Model
{
    protected $fillable = ['title','text'];
}
