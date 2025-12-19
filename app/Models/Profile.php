<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [ 
        'profile_name', 
        'is_active',
    ];
}
