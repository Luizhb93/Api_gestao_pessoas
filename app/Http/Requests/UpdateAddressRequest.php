<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAddressRequest extends FormRequest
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
            'is_active'    => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'city_id.exists'   => 'A cidade selecionada não existe em nossa base de dados.',
            'zip_code.size'    => 'O CEP deve conter exatamente 8 dígitos.',
            'required'         => 'O campo :attribute é obrigatório.',
            'max'              => 'O campo :attribute não pode ultrapassar :max caracteres.',
            'boolean'          => 'O valor do campo :attribute deve ser verdadeiro ou falso.',
        ];
    }
}
