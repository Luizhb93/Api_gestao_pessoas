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

    public function messages(): array
    {
        return [
            'city_id.required'  => 'City is required.',
            'city_id.exists'    => 'City not found.',
            'zip_code.size'     => 'Zip code must have 8 characters.',
        ];
    }
}
