<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $email
 * @property string|null $phone
 * @property int $sort
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact whereSort($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|FooterContact whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class FooterContact extends Model
{
    protected $fillable = ['email', 'phone', 'sort'];
}
