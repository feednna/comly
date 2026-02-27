<?php

namespace App\Models\Partners;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string|null $image
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CardSubcontractData whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class CardSubcontractData extends Model
{
    protected $table = 'partners_card_subcontract_data';

    protected $fillable = [
        'title',
        'description',
        'image',
    ];
}
