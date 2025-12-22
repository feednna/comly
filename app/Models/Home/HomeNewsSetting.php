<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

class HomeNewsSetting extends Model
{
    protected $table = 'home_news_settings';

    protected $fillable = [
        'title',
        'button_text',
        'button_link',
    ];
}
