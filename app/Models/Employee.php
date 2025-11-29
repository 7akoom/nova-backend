<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'ar_position',
        'en_position',
        'image',
        'email',
    ];
}
