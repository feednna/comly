<?php

namespace App\Models\Home;

use Illuminate\Database\Eloquent\Model;

class HomeNewsTag extends Model
{
    protected $table = 'home_news_tags';

    protected $fillable = [
        'news_id',
        'title',
        'green',
        'sort',
    ];

    public function news()
    {
        return $this->belongsTo(HomeNews::class, 'news_id');
    }
}
