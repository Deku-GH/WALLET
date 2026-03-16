<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTransferRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
          
          


        

        ];
    }
    public function messages(): array
    {
        return [
            'amount.required' => 'Le champ amount est obligatoire.',
            'amount.numeric' => 'Le champ amount doit être un nombre.',
            'amount.min' => 'Le montant doit être supérieur à 0.',
        ];
    }
}
