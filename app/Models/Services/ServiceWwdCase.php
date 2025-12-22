<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Services\ServiceWwd;

class ServiceWwdCase extends Model
{
    use HasFactory;

    protected $fillable = ['wwd_id', 'title', 'url', 'img'];

    public function wwd() {
        return $this->belongsTo(ServiceWwd::class, 'wwd_id');
    }
}
