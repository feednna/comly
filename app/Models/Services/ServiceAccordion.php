<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

class ServiceAccordion extends Model
{
    use HasFactory;

    protected $table = 'service_accordion';
    protected $fillable = ['service_id', 'title', 'content'];

    protected $casts = [
        'content' => 'string'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
