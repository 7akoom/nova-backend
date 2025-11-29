<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'ar_address',
        'en_address',
        'phone',
        'email',
        'facebook_url',
        'instagram_url',
        'ar_about_us',
        'en_about_us',
    ];
}
