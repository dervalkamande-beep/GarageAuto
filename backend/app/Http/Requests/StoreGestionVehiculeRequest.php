<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreGestionVehiculeRequest extends FormRequest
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
            'marque' => ['sometimes', 'string', 'max:30'],
            'modele' => ['required', 'string', 'max:30'],
            'immatriculation' => ['required', 'string', 'max:100', 'unique:vehicules,immatriculation'],
            'kilometrage' => ['required', 'integer', 'min:0'],
            'carburant' => ['sometimes', 'in:essence,diesel,hybride,electrique,autre'],
            'annee_mise_circulation' => ['sometimes', 'nullable' ,'integer'],
            'id_categorie' => ['nullable', 'integer', 'exists:categories_vehicules,id_categorie'],
            'id_utilisateur' => ['required', 'integer']
        ];
    }
    #[Override]
    public function messages(): array
    {
        return [
            'modele.required' => 'Le modele est obligatoire',
            'immatriculation.required' => 'L\'immatriculation est obligatoire',
            'immatriculation.unique' => 'L\'immatriculation deja utilise',
            'kilometrage.min' => 'Le kilometrage ne peut pas etre negatif',
            'kilometrage.required' => 'Le kilometrage est obligatoire',
            'id_categorie.exists' => 'Cette categorie n\'existe pas',
            'carburant.in' => 'choisissez un parmis les choix disponible',
            'id_utilisateur' => 'Utilisateur obligatoire'
            
        ];
    }
}
