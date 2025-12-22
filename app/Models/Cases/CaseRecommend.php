<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

class CaseRecommend extends Model
{
    protected $table = 'case_recommends';
    protected $fillable = [
        'case_id', 'text', 'video', 'poster', 'author', 'link', 'active', 'sort'
    ];

    protected $casts = [
        'author' => 'array',
    ];

    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id');
    }

    public function getVideoUrlAttribute()
    {
        return $this->video ? asset('video/' . $this->video) : null;
    }

    public function getPosterUrlAttribute()
    {
        return $this->poster ? asset('images/cases/' . $this->poster) : null;
    }
}
