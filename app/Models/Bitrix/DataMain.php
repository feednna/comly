<?php

namespace App\Models\Bitrix;

use Illuminate\Database\Eloquent\Model;

class DataMain extends Model
{
    protected $table = 'bitrix_data_main';
    protected $fillable = [
        'title',
        'description',
        'breadcrumbs_title',
        'breadcrumbs_title_mobile',
        'breadcrumbs_url',
    ];
}
