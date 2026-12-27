<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class ModifierServiceRequest extends FormRequest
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
            'nom_service' => ['required', 'string', 'max:100', Rule::unique('services','nom_service')->ignore($this->route('id'), 'id_service')],
            'description' => ['required', 'nullable', 'string', 'max:100'],
            'prix_indicatif' => ['required', 'integer', 'min:0'],
            'duree_estimee_min' => ['required', 'integer', 'min:1'],
            'actif' => ['required', 'boolean']
        ];
        
    }
    #[Override]
    public function messages(): array
    {
        return [
            'nom_service.unique' => 'Ce service existe deja',
            'nom_service.required' => 'Le nom du service est obligatoire',
            'prix_indicatif.required' => 'Le prix pour ce service est obligatoire est obligatoire',
            'prix_indicatif.min' => 'Le prix pour ce service doit etre superieur ou egale a 0',
            'duree_estimee_min.required' => 'La duree estimee pour ce service est obligatoire est obligatoire',
            'actif.required' => 'Le statut de ce service est obligatoire est obligatoire',
        ];
        
    }
}
