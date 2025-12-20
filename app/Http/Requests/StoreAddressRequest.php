<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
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
            'city_id'      => 'required|exists:cities,id',
            'street'       => 'required|string|max:100',
            'neighborhood' => 'required|string|max:100',
            'number'       => 'required|string|max:10',
            'zip_code'     => 'required|string|size:8',
            'complement'   => 'nullable|string|max:100',
            'is_active'    => 'nullable|boolean',
        ];
    }

    //Sobrescreve o método messages para traduzir as mensagem de erros
    public function messages(): array
    {
        return [
            'city_id.required' => 'A cidade é obrigatória.',
            'city_id.exists'   => 'A cidade selecionada é inválida ou não existe.',
            'zip_code.size'    => 'O CEP deve conter exatamente 8 dígitos.',
            'required'         => 'O campo :attribute é obrigatório.',
        ];
    }
}
