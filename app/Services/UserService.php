<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Exception;

class UserService
{
    public function search(array $filters) 
    {
        $query = User::query();

        if (!empty($filters['name'])) 
        {
            $query->where('name', 'like', '%'.$filters['name'].'%');
        }

        if (!empty($filters['cpf'])) 
        {
            $query->where('cpf', 'like', '%'.$filters['cpf'].'%');
        }

        if (!empty($filters['created_from']))
        {
            $query->whereDate('created_at', '>=', $filters['created_from']);
        }

        if (!empty($filters['created_to'])) 
        {
            $query->whereDate('created_at', '<=', $filters['created_to']);
        }

        return $query->with(['profile', 'addresses.city.state'])
                    ->orderBy('name', 'asc')
                    ->paginate(10);
    }

    public function deleteById(int $id): array
    {
        try 
        {
            $user = User::find($id);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Usuário não encontrado.',
                    'status'  => 404
                ];
            }

            $user->delete();

            return [
                'success' => true,
                'message' => 'Usuário deletado com sucesso.',
                'status'  => 200
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Falha ao deletar usuário.',
                'status'  => 404
            ];
        }
    }
}

