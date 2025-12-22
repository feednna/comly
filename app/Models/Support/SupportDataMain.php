<?php

namespace App\Models\Support;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportDataMain extends Model
{
    use HasFactory;

    protected $table = 'support_data_mains';

    protected $fillable = [
        'title',
        'description',
        'breadcrumbs_title_mobile',
        'breadcrumbs_title',
        'breadcrumbs_url',
    ];
}
