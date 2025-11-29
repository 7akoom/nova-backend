<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceFeature extends Model
{
    protected $fillable = [
        'service_id',
        'ar_feature',
        'en_feature',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
