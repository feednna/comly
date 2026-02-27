<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $button_text
 * @property string|null $button_link
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting whereButtonLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting whereButtonText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|HomeNewsSetting whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class HomeNewsSetting extends Model
{
    protected $table = 'home_news_settings';

    protected $fillable = [
        'title',
        'button_text',
        'button_link',
    ];
}
