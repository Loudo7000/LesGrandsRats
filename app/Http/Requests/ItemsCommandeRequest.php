<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemsCommandeRequest extends FormRequest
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
            'taille' => 'regex:/^([^0-9]*)$/',
            'couleur' => 'regex:/^([^0-9]*)$/',
        ];
    }

    public function messages()
    {
        return [
            'taille.regex' => "Vous devez choisir une grandeur",
            'couleur.regex' => "Vous devez choisir une couleur",
        ];
    }
}
