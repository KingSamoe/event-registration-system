<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model 
{
    protected $fillable = [
        'full_name',
        'phone',
        'organization',
        'position',
        'email'
    ];
}