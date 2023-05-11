<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProduitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'nom' => 'required|regex:/^([^0-9]*)$/',
        ];
    }

    public function messages()
    {
        return [
            'nom.required' => "Un nom de produit est requis",
            'nom.regex' => "Le nom du produit ne peut contenir de chiffre",
        ];
    }
}
