<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citie extends Model
{
    use HasFactory;

    //Garatir o uso nome Citie em inglês (City -> Cities)
    protected $table = 'cities';

    protected $fillable = [
        'state_id',
        'name',
    ];

    //Uma cidade pertence a um estado
    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    // Uma cidade pode ter vários endereços
    public function addresses()
    {
        return $this->hasMany(Addresse::class, 'city_id');
    }
}
