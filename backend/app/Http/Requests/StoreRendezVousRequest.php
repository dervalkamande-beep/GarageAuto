<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreRendezVousRequest extends FormRequest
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
            "id_vehicule" => ['required', 'integer'],
            "date_souhaitee" => ['required', 'date', 'after:now'],
            "id_service" => ['nullable', 'integer', 'exists:services,id_service'],
            "description_probleme" => ['nullable', 'string', 'max:255']
        ];
    }
    #[Override]
    public function messages(): array
    {
        return [
            'id_vehicule.required' => 'Veuillez selectionner un vehicules',
            'id_vehicule.integer' => 'Le vehicules selectionner est invalide',
            'date_souhaitee.required' => 'Veuillez choisir une date pour le rendez-vous',
            'date_souhaitee.date' => 'La date du rendez-vous est invalide',
            'date_souhaitee.after' => 'La date du rendez-vous doit etre dans le futur',
            'id_service.exists' => 'Ce service n\'existe pas'
        ];
    }
}
