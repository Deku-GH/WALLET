<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreWalletRequest extends FormRequest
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
            'name'=> "required|string|max:255",
            "currency"=> 'required|string',   
        ];
    }
      public function messages()
    {
        return [
             'name.required' => 'Le nom du wallet est obligatoire.',
            'currency.required'   => 'La devise sélectionnée n est pas valide.',
            
        ];
    }
    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();
        $response = response()->json([
            "success"=> false,
            'message' => 'Erreur de validation',
            'errors' => $errors->messages(),
        ], 422);

        throw new HttpResponseException($response);
    }
}
