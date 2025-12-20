<?php

namespace App\Services;

use App\Models\Addresse;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AddressService
{
    public function createForUser(User $user, array $data): Addresse
    {
        return DB::transaction(function () use ($user, $data) {

            // Cria o endereço
            $address = Addresse::create($data);

            //Cria o vínculo automaticamente
            $user->addresses()->attach($address->id);

            return $address;
        });
    }
}
