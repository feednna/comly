<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

class CaseFilter extends Model
{
    protected $table = 'case_filters';
    protected $fillable = ['title', 'type', 'active'];

    public function tags()
    {
        return $this->hasMany(CaseFilterTag::class);
    }
}
