<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserSearchRequest extends FormRequest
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
            'name' => 'nullable|string|max:150',
            'cpf' => 'nullable|string|max:11',
            'email' => 'nullable|string|email|max:150',
            'created_from' => 'nullable|date_format:Y-m-d',
            'created_to' => 'nullable|date_format:Y-m-d|after_or_equal:created_from',
        ];
    }

    //Sobrescreve o método messages para traduzir as mensagem de erros
    public function messages(): array
    {
        return [
            'date' => 'O campo :attribute deve ser uma data válida.',
            'after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
            'email' => 'O formato do e-mail é inválido.'
        ];
    }
}
