<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cases\Cases;
class CaseTag extends Model
{
    protected $table = 'case_tags';
    protected $fillable = ['case_id', 'title', 'url', 'active'];

    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id');
    }
}
