<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

class ServiceTech extends Model
{
    use HasFactory;
    protected $table = 'service_techs';

    protected $fillable = ['service_id', 'title', 'tags', 'description'];

    protected $casts = [
        'tags' => 'array'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
