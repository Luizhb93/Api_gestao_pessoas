<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    use HasFactory;

    protected $table = 'user_addresses';

    protected $fillable = [
        'user_id',
        'address_id',
    ];

    protected $attributes = [
        'is_active' => true,
    ];
    
    //Um vínculo pertence a um usuário 
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Um vínculo pertence a um endereço
    public function address()
    {
        return $this->belongsTo(Addresse::class);
    }
}
