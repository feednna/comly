<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

class CasesPageContent extends Model
{
    protected $table = 'cases_page_content';
    protected $fillable = ['title', 'description', 'banner', 'active'];

//    public function getBannerUrlAttribute()
//    {
//        return $this->banner ? asset('images/cases/' . $this->banner) : null;
//    }
}
