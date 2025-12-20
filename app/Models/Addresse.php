<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Addresse extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_id',
        'street',
        'neighborhood',
        'number',
        'zip_code',
        'complement',
        'is_active',
    ];

    // Um endereço pertence a uma cidade
    public function city()
    {
        return $this->belongsTo(Citie::class);
    }
    
    //Um endereço pode estar associado a muitos usuários
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_addresses'
        )->withTimestamps();
    }
}
