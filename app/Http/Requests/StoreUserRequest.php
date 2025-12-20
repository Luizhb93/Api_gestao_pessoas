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
            'is_active'  => 'sometimes|boolean',
        ];
    }

    //Sobrescreve o método messages para traduzir as mensagem de erros
    public function messages(): array
    {
        return [
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'email.unique' => 'Este endereço de e-mail já está sendo utilizado.',
            'cpf.size' => 'O CPF deve conter exatamente 11 dígitos.',
            'required' => 'O campo :attribute é obrigatório.',
        ];
    }
}
