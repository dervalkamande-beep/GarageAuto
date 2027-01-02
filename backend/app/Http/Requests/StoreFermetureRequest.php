<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreFermetureRequest extends FormRequest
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
            'date_debut' => ['required', 'date', 'after_or_equal:today'],
            'date_fin' => ['required', 'date', 'after_or_equal:today'],
            'motif' => ['required', 'string', 'max:255']
        ];
    }
    #[Override]
    public function messages(): array
    {
        return [
            'date_debut.required' => ' date de debut obligatoire',
            'date_fin.required' => ' date de fin obligatoire',
            'motif.required' => 'motif obligatoire',
        ];
    }
}
