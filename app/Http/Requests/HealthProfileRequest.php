<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class HealthProfileRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'age' => 'required|integer|min:1|max:150',
            'height_cm' => 'required|numeric|min:30|max:300',
            'weight_kg' => 'required|numeric|min:1|max:500',
            'nationality' => 'required|string|max:100',
            'gender' => 'required|string|in:male,female,other',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'age.required' => 'L\'âge est requis',
            'age.integer' => 'L\'âge doit être un nombre entier',
            'age.min' => 'L\'âge doit être supérieur à 0',
            'age.max' => 'L\'âge doit être inférieur à 150',
            'height_cm.required' => 'La taille est requise',
            'height_cm.numeric' => 'La taille doit être un nombre',
            'height_cm.min' => 'La taille doit être supérieure à 30 cm',
            'height_cm.max' => 'La taille doit être inférieure à 300 cm',
            'weight_kg.required' => 'Le poids est requis',
            'weight_kg.numeric' => 'Le poids doit être un nombre',
            'weight_kg.min' => 'Le poids doit être supérieur à 1 kg',
            'weight_kg.max' => 'Le poids doit être inférieur à 500 kg',
            'nationality.required' => 'La nationalité est requise',
            'nationality.string' => 'La nationalité doit être une chaîne de caractères',
            'nationality.max' => 'La nationalité ne doit pas dépasser 100 caractères',
            'gender.required' => 'Le genre est requis',
            'gender.in' => 'Le genre doit être male, female ou other',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Erreurs de validation',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}
