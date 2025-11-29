<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'ar_name',
        'en_name',
        'ar_title',
        'en_title',
        'icon',
    ];

    public function features()
    {
        return $this->hasMany(ServiceFeature::class);
    }
}
