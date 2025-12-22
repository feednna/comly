<?php

namespace App\Models\Cases;

use Illuminate\Database\Eloquent\Model;

class CaseDetailBlock extends Model
{
    protected $table = 'case_detail_blocks';
    protected $fillable = ['case_id', 'type', 'title', 'text', 'extra', 'active', 'sort'];

    protected $casts = [
        'extra' => 'array',
    ];

    public function case()
    {
        return $this->belongsTo(Cases::class, 'case_id');
    }
}
