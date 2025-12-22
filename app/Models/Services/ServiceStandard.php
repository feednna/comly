<?php

namespace App\Models\Services;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Service;

class ServiceStandard extends Model
{
    use HasFactory;

    protected $fillable = ['service_id', 'title', 'text', 'icon'];

    public function service() {
        return $this->belongsTo(Service::class);
    }
}
