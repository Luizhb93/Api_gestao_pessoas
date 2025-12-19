<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:150',
            'cpf'        => 'required|string|size:11|unique:users,cpf',
            'email'      => 'required|email|max:150|unique:users,email',
            'profile_id' => 'required|exists:profiles,id',
            'is_active'  => 'boolean',
        ];
    }
}
