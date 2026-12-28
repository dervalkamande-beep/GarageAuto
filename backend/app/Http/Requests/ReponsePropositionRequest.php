<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class ReponsePropositionRequest extends FormRequest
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
            'reponse' => ['required', 'in:accepter,refuser'],
        ];
    }

    
    public function messages(): array
    {
        return [
            'reponse.required' => 'reponse obligatoire',
            'reponse.in' => 'Veuillez entrer un choix valide'
        ];
    }
}
