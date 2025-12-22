<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

class HomeNews extends Model
{
    protected $table = 'home_news';

    protected $fillable = [
        'title',
        'date',
        'img',
        'url',
        'sort',
    ];

    public function tags()
    {
        return $this->hasMany(HomeNewsTag::class, 'news_id');
    }
}
