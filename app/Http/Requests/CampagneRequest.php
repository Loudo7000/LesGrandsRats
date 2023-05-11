<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampagneRequest extends FormRequest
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
            'nom' => 'required',
            'nbmax' => 'required|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'nom.required' => "Un nom est requis",
            'nbmax.required' => "Un nombre maximal d'items est requis",
            'nbmax.integer' => "Le nombre maximal d'items doit être un chiffre",
            'nbmax.min' => "Un minimum d'un item doit être disponible",
        ];
    }
}
