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
        $hasFilter = false; 

        if (isset($filters['name']) && trim($filters['name']) !== '') 
        {
            $query->where('name', 'like', '%'.$filters['name'].'%');
            $hasFilter = true;
        }

        if (isset($filters['cpf']) && trim($filters['cpf']) !== '') 
        {
            $query->where('cpf', 'like', '%'.$filters['cpf'].'%');
            $hasFilter = true;
        }

        if (isset($filters['email']) && trim($filters['email']) !== '') 
        {
            $query->where('email', 'like', '%'.$filters['email'].'%');
            $hasFilter = true;
        }

        if (isset($filters['created_from']) && $this->isValidDate($filters['created_from'])) 
        {
            $query->whereDate('created_at', '>=', $filters['created_from']);
            $hasFilter = true;
        }

        if (isset($filters['created_to']) && $this->isValidDate($filters['created_to'])) 
        {
            $query->whereDate('created_at', '<=', $filters['created_to']);
            $hasFilter = true;
        }

        if (!$hasFilter) 
        {
            return ['message' => 'No filters provided'];
        }
    
        $results = $query->with('profile')->get();
    
        if ($results->isEmpty()) 
        {
            return ['message' => 'No users found'];
        }
    
        return $results;
    }

    private function isValidDate($date)
    {
        try {
            return Carbon::parse($date) !== false;
        } catch (Exception $e) {
            return false;
        }
    }

    public function deleteById(int $id): array
    {
        try 
        {
            $user = User::find($id);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found',
                    'status'  => 404
                ];
            }

            $user->delete();

            return [
                'success' => true,
                'message' => 'User deleted successfully',
                'status'  => 200
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to delete user',
                'status'  => 500
            ];
        }
    }
}

