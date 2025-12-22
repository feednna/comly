<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

class ServiceWwd extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'list'];
    protected $table = 'service_wwd';

    protected $casts = [
        'list' => 'array'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }

    public function cases() {
        return $this->hasMany(ServiceWwdCase::class);
    }
}
