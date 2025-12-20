<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Addresse extends Model
{
    use HasFactory;
     //Garatir o uso nome Addresse em inglês (Address -> Addresses)
    protected $table = 'addresses';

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
        return $this->belongsTo(Citie::class, 'city_id');
    }
    
    //Um endereço pode estar associado a muitos usuários
    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_addresses',
            'address_id',
            'user_id'
        )->withTimestamps();
    }
}
