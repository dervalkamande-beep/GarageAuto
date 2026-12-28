<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class InscriptionRequest extends FormRequest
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
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:utilisateurs,email'],
            'telephone' => ['required', 'string', 'max:30', 'unique:utilisateurs,telephone'],
            'adresse' => ['string', 'max:255'],
            'mot_de_passe' => ['required', 'string', 'min:8']
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'le nom est obligatoire',
            'prenom.required' => 'le prenom est obligatoire',
            'email.required' => 'email obligatoire',
            'email.unique' => 'email invalide',
            'telephone.required' => 'numero de telephone obligatoire',
            'telephone.unique' => 'numero de telephone invalide',
            'mot_de_passe.required' => 'mot de passe obligatoire',
            'mot_de_passe.min' => 'le mot de passe doit contenir au moin 8 caracteres'
        ];
    }
}
