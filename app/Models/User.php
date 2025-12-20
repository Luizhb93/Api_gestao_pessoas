<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'cpf',
        'email',
        'profile_id',
        'is_active',
    ];

    // Define o valor padrão para novos objetos em memória
    protected $attributes = [
        'is_active' => true,
    ];

    //Um usuario possui um perfil
    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    //Um usuário pode ter muitos endereços
    public function addresses()
    {
        return $this->belongsToMany(
            Addresse::class,
            'user_addresses',
            'user_id',
            'address_id'
        )->withTimestamps();
    }
}
