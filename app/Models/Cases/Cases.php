<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

class Cases extends Model
{
        protected $table = 'cases';
        protected $fillable = ['title', 'slug', 'img', 'active', 'name',];

        // Связи
        public function tags()
    {
        return $this->hasMany(CaseTag::class, 'case_id');
    }

        public function detailBlocks()
    {
        return $this->hasMany(CaseDetailBlock::class, 'case_id')->orderBy('sort');
    }

        public function recommends()
    {
        return $this->hasMany(CaseRecommend::class, 'case_id')->orderBy('sort');
    }

        // Аксессор для изображения
        public function getImageUrlAttribute()
    {
        return $this->img ? asset('images/icons/' . $this->img) : null;
    }
}
