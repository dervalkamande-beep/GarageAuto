<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class TraitementRendezVousRequest extends FormRequest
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
            'action' => ['required', 'in:confirmer,proposer,refuser'],
            'date_proposee' => ['required_if:action,proposer', 'date', 'after:now'],
        ];
    }

    
    public function messages(): array
    {
        return [
            'action.required' => 'Veuillez choisir un statut a la requete',
            'action.in' => 'Veuillez entrez unchoix valide',
            'date_proposee.date' => 'Veuillez choisir une date',
            'date_proposee.after' => 'Veuillez choisir une date dans le futur'
        ];
    }
}
