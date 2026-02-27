<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $name
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $task
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest whereTask($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRequest whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ProjectRequest extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'task'];
}
