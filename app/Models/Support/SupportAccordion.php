<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $content
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAccordion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAccordion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAccordion query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAccordion whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAccordion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAccordion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAccordion whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SupportAccordion whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SupportAccordion extends Model
{
    protected $fillable = ['title', 'content'];
}
