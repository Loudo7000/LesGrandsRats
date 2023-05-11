<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'email' => 'required|email|unique:App\Models\User,email',
            'password' => 'required|confirmed',
        ];
    }

    public function messages()
    {
    return [
        'nom.required' => "Un nom est requis",
        'nom.regex' => "Le nom ne peut contenir de chiffre",
        'email.required' => "Un email est requis",
        'email.email' => "Un email valique est requis",
        'email.unique' => "Cette email est déjà utilisé",
        'password.required' => "Un mot de passe est requis",
        'password.confirmed' => "Les mots de passes ne correspond pas",
    ];
    }
}
