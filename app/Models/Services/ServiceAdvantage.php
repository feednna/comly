<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

class ServiceAdvantage extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'icon', 'description'];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
