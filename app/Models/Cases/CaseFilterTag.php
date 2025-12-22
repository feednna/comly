<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

class CaseFilterTag extends Model
{
    protected $table = 'case_filter_tags';
    protected $fillable = ['case_filter_id', 'name', 'link', 'active'];

    public function filter()
    {
        return $this->belongsTo(CaseFilter::class, 'case_filter_id');
    }
}
