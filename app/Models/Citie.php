<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citie extends Model
{
    use HasFactory;

    protected $fillable = [
        'state_id',
        'name',
    ];

    //Uma cidade pertence a um estado
    public function state()
    {
        return $this->belongsTo(State::class);
    }

    // Uma cidade pode ter vários endereços
    public function addresses()
    {
        return $this->hasMany(Addresse::class);
    }
}
