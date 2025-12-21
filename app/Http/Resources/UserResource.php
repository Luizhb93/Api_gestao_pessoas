<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'cpf'        => $this->cpf,
            'email'      => $this->email,
            'is_active'  => (bool) $this->is_active,
            // Retornamos apenas o nome do perfil
            'profile'    => $this->profile->profile_name ?? null,
            // Formatamos os endereços para virem limpos
            'addresses'  => $this->addresses->map(function ($address) {
                return [
                    'id'           => $address->id,
                    'street'       => $address->street,
                    'neighborhood' => $address->neighborhood,
                    'number'       => $address->number,
                    'zip_code'     => $address->zip_code,
                    'city'         => $address->city->name,
                    'state'        => $address->city->state->uf,
                    'is_active'    => (bool) $address->is_active,
                ];
            }),
        ];
    }
}
