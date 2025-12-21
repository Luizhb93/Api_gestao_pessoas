<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
    public function rules(): array {
        $user = $this->route('user');

        return [
            'name' => 'required|string|max:150',
            'cpf' => [
                'required',
                'string',
                'size:11',
                Rule::unique('users', 'cpf')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:150',
                // Ignora o e-mail do próprio usuário na verificação de "unique"
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'profile_id' => 'required|exists:profiles,id',
            'is_active'  => 'sometimes|boolean',
        ];
    }
    
    //Sobrescreve o método messages para traduzir as mensagem de erros
    public function messages(): array
    {
        return [
            'cpf.unique' => 'Este CPF já está sendo utilizado por outro usuário.',
            'cpf.size'   => 'O CPF deve conter 11 dígitos.',
            'required'   => 'O campo :attribute é obrigatório.',
            'exists'     => 'O :attribute selecionado é inválido.',
        ];
    }
}
